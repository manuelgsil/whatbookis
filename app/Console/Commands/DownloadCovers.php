<?php

namespace App\Console\Commands;

use App\Models\Libro;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadCovers extends Command
{
    protected $signature = 'books:download-covers
                            {--force : Redownload even if local copy exists}';

    protected $description = 'Descarga portadas de Standard Ebooks (thumbnail) a storage local';

    public function handle(): int
    {
        $libros = Libro::whereNotNull('portada_url')
            ->where('portada_url', 'like', '%standardebooks.org%')
            ->get();

        $this->info("Portadas a descargar: {$libros->count()}");

        Storage::disk('public')->makeDirectory('covers');

        $bar       = $this->output->createProgressBar($libros->count());
        $ok        = 0;
        $fail      = 0;
        $skipped   = 0;

        foreach ($libros as $libro) {
            $filename  = 'covers/' . $libro->id . '.jpg';
            $localPath = Storage::disk('public')->path($filename);

            if (! $this->option('force') && Storage::disk('public')->exists($filename)) {
                $libro->portada_url = Storage::url($filename);
                $libro->save();
                $skipped++;
                $bar->advance();
                continue;
            }

            // Construir URL del thumbnail desde la URL del cover completo
            $thumbnailUrl = str_replace(
                'downloads/cover.jpg',
                'downloads/cover-thumbnail.jpg',
                $libro->portada_url
            );

            // Si la URL no era de cover.jpg, intentamos añadir -thumbnail
            if ($thumbnailUrl === $libro->portada_url) {
                $thumbnailUrl = str_replace('.jpg', '-thumbnail.jpg', $libro->portada_url);
            }

            try {
                $response = Http::timeout(15)->get($thumbnailUrl);

                if ($response->successful()) {
                    Storage::disk('public')->put($filename, $response->body());
                    $libro->portada_url = Storage::url($filename);
                    $libro->save();
                    $ok++;
                } else {
                    $fail++;
                }
            } catch (\Exception $e) {
                $fail++;
            }

            $bar->advance();
            usleep(150000); // 150ms entre peticiones para no sobrecargar el servidor
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Descargadas', 'Ya existían', 'Fallidas'],
            [[$ok, $skipped, $fail]]
        );

        if ($fail > 0) {
            $this->warn("{$fail} portadas no se pudieron descargar (URLs rotas o errores de red).");
        }

        return self::SUCCESS;
    }
}
