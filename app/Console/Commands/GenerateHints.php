<?php

namespace App\Console\Commands;

use App\Models\Libro;
use App\Models\Pista;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GenerateHints extends Command
{
    protected $signature = 'books:generate-hints
                            {--limit=50 : Libros a procesar por ejecución}
                            {--all : Procesar todos sin límite}
                            {--dry-run : Mostrar qué se procesaría sin tocar la BD}';

    protected $description = 'Genera pistas IA para libros usando Ollama (salta los que no reconoce)';

    private string $modelo = 'qwen3.5:9b';
    private string $apiUrl = 'http://localhost:11434/api/generate';

    // Longitud mínima del párrafo para considerar el libro válido
    private int $minParrafoLen = 100;

    public function handle(): int
    {
        try {
            Http::timeout(3)->get('http://localhost:11434');
        } catch (\Exception $e) {
            $this->error('Ollama no está corriendo.');
            return self::FAILURE;
        }

        $query = Libro::where('activo', true)
            ->whereNotNull('primer_parrafo')
            ->whereRaw('LENGTH(primer_parrafo) >= ?', [$this->minParrafoLen])
            ->whereDoesntHave('pistas', fn($q) => $q->where('tipo', 'ia'))
            ->with(['autor', 'temas']);

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $libros = $query->get();
        $total  = $libros->count();

        $this->info("Libros candidatos: {$total}");
        $this->info("(Descartados previamente por párrafo corto < {$this->minParrafoLen} chars: " .
            Libro::where('activo', true)->whereRaw('LENGTH(primer_parrafo) < ?', [$this->minParrafoLen])->count() . ')');

        if ($this->option('dry-run')) {
            $this->warn('[dry-run] No se escribirá nada en la BD.');
            $libros->take(5)->each(fn($l) => $this->line("  - {$l->titulo}"));
            return self::SUCCESS;
        }

        $ok           = 0;
        $desconocidos = 0;
        $errores      = 0;

        $bar = $this->output->createProgressBar($total);

        foreach ($libros as $libro) {
            try {
                $pista = $this->generarPista($libro);

                if ($pista === null) {
                    $desconocidos++;
                    $bar->advance();
                    continue;
                }

                Pista::create([
                    'libro_id'  => $libro->id,
                    'tipo'      => 'ia',
                    'contenido' => $pista,
                ]);

                $ok++;

            } catch (\Exception $e) {
                $this->newLine();
                $this->line("  <error>ERROR</error> {$libro->titulo}: {$e->getMessage()}");
                $errores++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Pistas generadas', 'Libros desconocidos/saltados', 'Errores'],
            [[$ok, $desconocidos, $errores]]
        );

        return self::SUCCESS;
    }

    private function generarPista(Libro $libro): ?string
    {
        $autor = $libro->autor?->nombre ?? 'autor desconocido';
        $anio  = $libro->anio_publicacion ?? 'año desconocido';

        $prompt = <<<PROMPT
/no_think
Eres un experto en literatura. Te voy a dar el título y el primer párrafo de un libro.

TÍTULO: "{$libro->titulo}"
AUTOR: {$autor}
AÑO: {$anio}
PRIMER PÁRRAFO: "{$libro->primer_parrafo}"

Tu tarea: escribir UNA sola frase en español que sirva de pista para que alguien adivine el título.
La pista debe hablar de los temas, el tono, el contexto histórico o la trama sin revelar el título ni el nombre del autor.

REGLAS IMPORTANTES:
- Si no conoces este libro con certeza, responde ÚNICAMENTE con: DESCONOCIDO
- Si es un poema, colección de poesía, obra muy corta o un texto que no es una novela o relato, responde ÚNICAMENTE con: DESCONOCIDO
- NO inventes ni supongas. Si no estás seguro, responde DESCONOCIDO
- Si sí lo conoces, responde SOLO con la frase de la pista, sin comillas, sin explicaciones

PISTA:
PROMPT;

        $response = Http::timeout(120)->post($this->apiUrl, [
            'model'  => $this->modelo,
            'prompt' => $prompt,
            'stream' => false,
            'options' => [
                'temperature' => 0.2,
                'num_predict' => 120,
            ],
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException("Ollama HTTP {$response->status()}");
        }

        $texto = trim($response->json('response') ?? '');

        // Si responde DESCONOCIDO (o variantes) → saltar
        if (empty($texto) || stripos($texto, 'DESCONOCIDO') !== false) {
            return null;
        }

        // Limpieza básica: quitar comillas envolventes si las añade
        $texto = trim($texto, '"\'');

        // Validación mínima: al menos 15 palabras
        if (str_word_count($texto) < 15) {
            return null;
        }

        return $texto;
    }
}
