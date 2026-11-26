<?php

namespace App\Console\Commands;

use App\Models\Libro;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TranslateBooks extends Command
{
    protected $signature   = 'books:translate {--limit=50} {--all}';
    protected $description = 'Traduce primer_parrafo y titulo al español usando DeepL';

    private string $apiKey;
    private string $apiUrl = 'https://api-free.deepl.com/v2/translate';

    public function handle(): int
    {
        $this->apiKey = config('services.deepl.key');

        if (! $this->apiKey) {
            $this->error('DEEPL_API_KEY no configurada en .env');
            return self::FAILURE;
        }

        $query = Libro::where(function ($q) {
            $q->whereNull('primer_parrafo_es')
              ->orWhereNull('titulo_es');
        })->whereNotNull('primer_parrafo');

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $libros = $query->get();
        $this->info("Libros a traducir: {$libros->count()}");

        $ok = 0;
        $errors = 0;

        foreach ($libros as $libro) {
            $textos = [];
            if (! $libro->primer_parrafo_es && $libro->primer_parrafo) {
                $textos[] = $libro->primer_parrafo;
            }
            if (! $libro->titulo_es && $libro->titulo) {
                $textos[] = $libro->titulo;
            }

            if (empty($textos)) continue;

            try {
                $traducciones = $this->traducir($textos);

                $updates = [];
                $i = 0;
                if (! $libro->primer_parrafo_es && $libro->primer_parrafo) {
                    $updates['primer_parrafo_es'] = $traducciones[$i++] ?? null;
                }
                if (! $libro->titulo_es && $libro->titulo) {
                    $updates['titulo_es'] = $traducciones[$i++] ?? null;
                }

                $libro->update($updates);
                $this->line("  <info>OK</info> {$libro->titulo}");
                $ok++;

                // Pausa breve para no saturar la API
                usleep(200_000);

            } catch (\Exception $e) {
                $this->line("  <error>ERROR</error> {$libro->titulo}: {$e->getMessage()}");
                $errors++;
            }
        }

        $this->info("Traducidos: {$ok} | Errores: {$errors}");
        return self::SUCCESS;
    }

    private function traducir(array $textos): array
    {
        $response = Http::withHeaders([
            'Authorization' => "DeepL-Auth-Key {$this->apiKey}",
        ])->post($this->apiUrl, [
            'text'        => $textos,
            'source_lang' => 'EN',
            'target_lang' => 'ES',
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException("DeepL error {$response->status()}: {$response->body()}");
        }

        return collect($response->json('translations'))
            ->pluck('text')
            ->toArray();
    }
}
