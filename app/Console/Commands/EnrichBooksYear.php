<?php

namespace App\Console\Commands;

use App\Models\Libro;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class EnrichBooksYear extends Command
{
    protected $signature = 'books:enrich-year
                            {--limit=100 : Libros a procesar por ejecución}
                            {--all : Procesar todos sin límite}
                            {--dry-run : Mostrar qué se procesaría sin tocar la BD}';

    protected $description = 'Infiere anio_publicacion para libros que no lo tienen usando Ollama';

    private string $modelo = 'qwen3.5:9b';
    private string $apiUrl = 'http://localhost:11434/api/generate';

    public function handle(): int
    {
        try {
            Http::timeout(3)->get('http://localhost:11434');
        } catch (\Exception $e) {
            $this->error('Ollama no está corriendo.');
            return self::FAILURE;
        }

        $query = Libro::where('activo', true)
            ->whereNull('anio_publicacion')
            ->with('autor');

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $libros = $query->get();
        $this->info("Libros sin año: {$libros->count()}");

        if ($this->option('dry-run')) {
            $libros->take(5)->each(fn($l) => $this->line("  - {$l->titulo}"));
            return self::SUCCESS;
        }

        $ok      = 0;
        $nulos   = 0;
        $errores = 0;
        $bar     = $this->output->createProgressBar($libros->count());

        foreach ($libros as $libro) {
            try {
                $año = $this->inferirAño($libro);

                if ($año) {
                    $libro->update(['anio_publicacion' => $año]);
                    $ok++;
                } else {
                    $nulos++;
                }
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
            ['Años asignados', 'Desconocidos', 'Errores'],
            [[$ok, $nulos, $errores]]
        );

        return self::SUCCESS;
    }

    private function inferirAño(Libro $libro): ?int
    {
        $autor = $libro->autor?->nombre ?? 'autor desconocido';

        $prompt = <<<PROMPT
/no_think
¿En qué año fue publicado por primera vez el libro "{$libro->titulo}" de {$autor}?

Responde ÚNICAMENTE con el año en formato numérico de 4 dígitos (ej: 1884).
Si no lo sabes con certeza, responde: DESCONOCIDO
No añadas explicaciones ni texto adicional.

AÑO:
PROMPT;

        $response = Http::timeout(120)->post($this->apiUrl, [
            'model'  => $this->modelo,
            'prompt' => $prompt,
            'stream' => false,
            'options' => [
                'temperature' => 0.1,
                'num_predict' => 10,
            ],
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException("Ollama HTTP {$response->status()}");
        }

        $texto = trim($response->json('response') ?? '');

        if (empty($texto) || stripos($texto, 'DESCONOCIDO') !== false) {
            return null;
        }

        // Extraer el primer número de 4 dígitos que parezca un año válido
        if (preg_match('/\b(1[0-9]{3}|20[0-2][0-9])\b/', $texto, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }
}
