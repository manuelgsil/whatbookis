<?php

namespace App\Console\Commands;

use App\Models\Autor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class EnrichAutoresOllama extends Command
{
    protected $signature   = 'autores:enrich {--limit=50} {--all}';
    protected $description = 'Rellena nacimiento, fallecimiento, nacionalidad y biografía de autores usando Ollama';

    private string $modelo = 'qwen3.5:9b';
    private string $apiUrl = 'http://localhost:11434/api/generate';

    public function handle(): int
    {
        // Verificar que Ollama está corriendo
        try {
            Http::timeout(3)->get('http://localhost:11434');
        } catch (\Exception $e) {
            $this->error('Ollama no está corriendo. Abre la app de Ollama primero.');
            return self::FAILURE;
        }

        $query = Autor::where(function ($q) {
            $q->whereNull('nacimiento')
              ->orWhereNull('nacionalidad')
              ->orWhereNull('biografia_corta');
        });

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $autores = $query->get();
        $this->info("Autores a enriquecer: {$autores->count()}");

        $ok = 0;
        $errores = 0;

        foreach ($autores as $autor) {
            try {
                $prompt = <<<PROMPT
/no_think
Sobre el autor literario "{$autor->nombre}", responde ÚNICAMENTE con un JSON válido con estos campos:
- nacimiento: año de nacimiento (número entero, null si no se sabe)
- fallecimiento: año de fallecimiento (número entero, null si sigue vivo o no se sabe)
- nacionalidad: nacionalidad en español (string, ej: "Inglesa", "Española", "Francesa")
- biografia_corta: biografía de 2-3 frases en español

Responde SOLO con el JSON, sin explicaciones, sin markdown, sin bloques de código.
Ejemplo: {"nacimiento":1547,"fallecimiento":1616,"nacionalidad":"Española","biografia_corta":"..."}
PROMPT;

                $respuesta = $this->llamarOllama($prompt);
                $datos = json_decode($respuesta, true);

                if (! $datos || ! is_array($datos)) {
                    $this->line("  <comment>--</comment> {$autor->nombre}: JSON inválido");
                    $errores++;
                    continue;
                }

                $updates = [];
                if (! $autor->nacimiento && isset($datos['nacimiento'])) {
                    $updates['nacimiento'] = $datos['nacimiento'];
                }
                if (! $autor->fallecimiento && isset($datos['fallecimiento'])) {
                    $updates['fallecimiento'] = $datos['fallecimiento'];
                }
                if (! $autor->nacionalidad && ! empty($datos['nacionalidad'])) {
                    $updates['nacionalidad'] = $datos['nacionalidad'];
                }
                if (! $autor->biografia_corta && ! empty($datos['biografia_corta'])) {
                    $updates['biografia_corta'] = $datos['biografia_corta'];
                }

                if ($updates) {
                    $autor->update($updates);
                    $this->line("  <info>OK</info> {$autor->nombre} ({$datos['nacionalidad']} {$datos['nacimiento']}-{$datos['fallecimiento']})");
                    $ok++;
                }

            } catch (\Exception $e) {
                $this->line("  <error>ERROR</error> {$autor->nombre}: {$e->getMessage()}");
                $errores++;
            }
        }

        $this->info("Enriquecidos: {$ok} | Errores: {$errores}");
        return self::SUCCESS;
    }

    private function llamarOllama(string $prompt): string
    {
        $response = Http::timeout(120)->post($this->apiUrl, [
            'model'  => $this->modelo,
            'prompt' => $prompt,
            'stream' => false,
            'options' => [
                'temperature' => 0.1,
            ],
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException("Ollama error {$response->status()}: {$response->body()}");
        }

        return $response->json('response') ?? '';
    }
}
