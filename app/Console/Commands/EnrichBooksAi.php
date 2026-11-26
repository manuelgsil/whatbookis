<?php

namespace App\Console\Commands;

use App\Models\Autor;
use App\Models\MovimientoLiterario;
use App\Models\Tema;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class EnrichBooksAi extends Command
{
    protected $signature   = 'books:enrich-ai {--limit=50} {--all} {--only=autores : autores|temas}';
    protected $description = 'Asigna movimientos literarios a autores y categorías a temas usando Gemini';

    private string $apiKey;
    private string $apiUrl  = 'https://api.groq.com/openai/v1/chat/completions';
    private string $modelo  = 'llama-3.1-8b-instant';

    public function handle(): int
    {
        $this->apiKey = config('services.groq.key');

        if (! $this->apiKey) {
            $this->error('GROQ_API_KEY no configurada en .env');
            return self::FAILURE;
        }

        $only = $this->option('only');

        if ($only === 'autores' || $only === 'all') {
            $this->enriquecerAutores();
        }

        if ($only === 'temas' || $only === 'all') {
            $this->categorizarTemas();
        }

        return self::SUCCESS;
    }

    private function enriquecerAutores(): void
    {
        $movimientos = MovimientoLiterario::pluck('id', 'nombre')->toArray();
        $nombresMovimientos = implode(', ', array_keys($movimientos));

        $query = Autor::whereNull('movimiento_literario_id');

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $autores = $query->get();
        $this->info("Autores sin movimiento: {$autores->count()}");

        $ok = 0;
        $sinDatos = 0;

        foreach ($autores as $autor) {
            try {
                $prompt = "Dado el autor literario \"{$autor->nombre}\" ({$autor->nacionalidad}, {$autor->nacimiento}-{$autor->fallecimiento}), "
                    . "¿a cuál de estos movimientos literarios pertenece principalmente? "
                    . "Responde ÚNICAMENTE con el nombre exacto del movimiento de esta lista, sin explicaciones: "
                    . $nombresMovimientos
                    . ". Si no encaja en ninguno responde: ninguno";

                $respuesta = $this->llamarGemini($prompt);
                $respuesta = trim($respuesta);

                if (isset($movimientos[$respuesta])) {
                    $autor->update(['movimiento_literario_id' => $movimientos[$respuesta]]);
                    $this->line("  <info>OK</info> {$autor->nombre} → {$respuesta}");
                    $ok++;
                } else {
                    $this->line("  <comment>--</comment> {$autor->nombre} → '{$respuesta}' (no reconocido)");
                    $sinDatos++;
                }

                usleep(2_500_000); // 2.5s entre peticiones (~24 rpm)

            } catch (\Exception $e) {
                $this->line("  <error>ERROR</error> {$autor->nombre}: {$e->getMessage()}");
            }
        }

        // Propagar movimiento de autor a sus libros
        $propagados = 0;
        Autor::whereNotNull('movimiento_literario_id')->each(function ($autor) use (&$propagados) {
            $n = $autor->libros()->whereNull('movimiento_literario_id')
                ->update(['movimiento_literario_id' => $autor->movimiento_literario_id]);
            $propagados += $n;
        });

        $this->info("Autores asignados: {$ok} | Sin encaje: {$sinDatos} | Libros propagados: {$propagados}");
    }

    private function categorizarTemas(): void
    {
        $categorias = implode(', ', array_keys(\App\Models\Tema::CATEGORIAS));

        $query = Tema::whereNull('categoria');

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $temas = $query->get();
        $this->info("Temas sin categoría: {$temas->count()}");

        $ok = 0;

        foreach ($temas as $tema) {
            try {
                $prompt = "El tema literario \"{$tema->nombre}\" ¿a cuál de estas categorías pertenece? "
                    . "Responde ÚNICAMENTE con la clave exacta de esta lista, sin explicaciones: "
                    . $categorias
                    . ". Si no encaja en ninguna responde: ninguno";

                $respuesta = trim($this->llamarGemini($prompt));

                if (array_key_exists($respuesta, \App\Models\Tema::CATEGORIAS)) {
                    $tema->update(['categoria' => $respuesta]);
                    $this->line("  <info>OK</info> {$tema->nombre} → {$respuesta}");
                    $ok++;
                } else {
                    $this->line("  <comment>--</comment> {$tema->nombre} → '{$respuesta}'");
                }

                usleep(2_500_000);

            } catch (\Exception $e) {
                $this->line("  <error>ERROR</error> {$tema->nombre}: {$e->getMessage()}");
            }
        }

        $this->info("Temas categorizados: {$ok}");
    }

    private function llamarGemini(string $prompt): string
    {
        $response = Http::withToken($this->apiKey)
            ->post($this->apiUrl, [
                'model'       => $this->modelo,
                'messages'    => [['role' => 'user', 'content' => $prompt]],
                'temperature' => 0.1,
                'max_tokens'  => 50,
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException("Groq error {$response->status()}: {$response->body()}");
        }

        return $response->json('choices.0.message.content') ?? 'ninguno';
    }
}
