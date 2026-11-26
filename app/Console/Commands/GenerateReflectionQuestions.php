<?php

namespace App\Console\Commands;

use App\Models\Libro;
use App\Models\PreguntaReflexion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GenerateReflectionQuestions extends Command
{
    protected $signature = 'books:reflection-questions
                            {--limit=50 : Número de libros a procesar}
                            {--all : Procesar todos los libros sin límite}
                            {--nivel=bachillerato : Nivel educativo (bachillerato, secundaria, universidad)}';

    protected $description = 'Genera 3 preguntas de reflexión por libro para uso en el aula vía Qwen/Ollama';

    public function handle(): int
    {
        if (! $this->checkOllama()) {
            $this->error('Ollama no está disponible en http://localhost:11434. Abórtando.');
            return self::FAILURE;
        }

        $nivel = $this->option('nivel');

        $query = Libro::where('activo', true)
            ->whereNotNull('primer_parrafo')
            ->whereDoesntHave('preguntasReflexion')
            ->with(['autor', 'movimientoLiterario']);

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $libros = $query->get();

        if ($libros->isEmpty()) {
            $this->info('No hay libros pendientes de generación de preguntas.');
            return self::SUCCESS;
        }

        $this->info("Generando preguntas de reflexión para {$libros->count()} libros con Qwen (nivel: {$nivel})...");

        $bar = $this->output->createProgressBar($libros->count());
        $bar->start();

        $librosProcesados  = 0;
        $preguntasGeneradas = 0;
        $errores            = 0;

        foreach ($libros as $libro) {
            $bar->advance();

            $preguntas = $this->consultarQwen($libro, $nivel);

            if ($preguntas === null) {
                $errores++;
                continue;
            }

            foreach ($preguntas as $item) {
                $pregunta = $item['pregunta'] ?? null;

                if (empty($pregunta)) {
                    continue;
                }

                PreguntaReflexion::create([
                    'libro_id' => $libro->id,
                    'pregunta' => $pregunta,
                    'nivel'    => $nivel,
                ]);

                $preguntasGeneradas++;
            }

            $librosProcesados++;
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Libros procesados', 'Preguntas generadas', 'Errores'],
            [[$librosProcesados, $preguntasGeneradas, $errores]]
        );

        return self::SUCCESS;
    }

    private function checkOllama(): bool
    {
        try {
            $response = Http::timeout(3)->get('http://localhost:11434');
            return $response->successful();
        } catch (\Exception) {
            return false;
        }
    }

    private function consultarQwen(Libro $libro, string $nivel): ?array
    {
        $autorNombre    = $libro->autor?->nombre ?? 'Desconocido';
        $anio           = $libro->anio_publicacion ?? 'desconocido';
        $movimiento     = $libro->movimientoLiterario?->nombre ?? 'desconocido';
        $fragmento      = mb_substr($libro->primer_parrafo, 0, 400);

        $prompt = <<<PROMPT
Eres un profesor de literatura experto en didáctica. Genera exactamente 3 preguntas de reflexión en español para uso en el aula.

Libro:
- Título: "{$libro->titulo}"
- Autor: "{$autorNombre}"
- Año: {$anio}
- Movimiento literario: {$movimiento}
- Primer párrafo: "{$fragmento}"

Nivel educativo: {$nivel}

Las preguntas deben:
- Estar en español
- Ser apropiadas para el nivel {$nivel}
- Fomentar el análisis literario, la reflexión sobre el contexto histórico o la conexión personal con los temas
- Ser abiertas y estimular el pensamiento crítico
- Evitar preguntas de memorización o de sí/no

Responde ÚNICAMENTE con un array JSON de exactamente 3 objetos, sin texto adicional:
[{"pregunta": "..."}, {"pregunta": "..."}, {"pregunta": "..."}]
PROMPT;

        try {
            $response = Http::timeout(60)->post('http://localhost:11434/api/generate', [
                'model'  => 'qwen3.5:9b',
                'prompt' => $prompt,
                'stream' => false,
                'options' => ['temperature' => 0.1],
            ]);

            if (! $response->successful()) {
                return null;
            }

            $texto = $response->json('response') ?? '';

            if (! preg_match('/\[.*\]/s', $texto, $matches)) {
                return null;
            }

            $datos = json_decode($matches[0], true);

            return is_array($datos) ? $datos : null;
        } catch (\Exception) {
            return null;
        }
    }
}
