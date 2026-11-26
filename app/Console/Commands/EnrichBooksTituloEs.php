<?php

namespace App\Console\Commands;

use App\Models\Libro;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class EnrichBooksTituloEs extends Command
{
    protected $signature = 'books:titulo-es
                            {--limit=100 : Número de libros a procesar}
                            {--all : Procesar todos}';

    protected $description = 'Rellena titulo_es desde el interwiki ES de Wikipedia para libros en inglés';

    public function handle(): int
    {
        $query = Libro::where('activo', true)
            ->where('idioma_original', '!=', 'es')
            ->whereNull('titulo_es');

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $libros = $query->get(['id', 'titulo', 'titulo_es']);

        if ($libros->isEmpty()) {
            $this->info('No hay libros pendientes.');
            return self::SUCCESS;
        }

        $this->info("Procesando {$libros->count()} libros...");
        $bar = $this->output->createProgressBar($libros->count());
        $bar->start();

        $rellenados = 0;
        $sinWiki    = 0;

        foreach ($libros as $libro) {
            $titulo   = $this->limpiarTitulo($libro->titulo);
            $tituloEs = $this->obtenerTituloEs($titulo);

            if ($tituloEs) {
                $libro->titulo_es = $tituloEs;
                $libro->save();
                $rellenados++;
            } else {
                $sinWiki++;
            }

            $bar->advance();
            usleep(600000);
        }

        $bar->finish();
        $this->newLine(2);
        $this->table(['Rellenados', 'Sin Wikipedia ES'], [[$rellenados, $sinWiki]]);

        return self::SUCCESS;
    }

    private function limpiarTitulo(string $titulo): string
    {
        $titulo = preg_replace('/\s*[-:,]\s*(tomo|vol|volume|part|book|complete)\s*.*$/i', '', $titulo);
        $titulo = preg_replace('/\s*\(.*\)$/', '', $titulo);
        return trim($titulo);
    }

    private function obtenerTituloEs(string $titulo): ?string
    {
        try {
            $search = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get('https://en.wikipedia.org/w/api.php', [
                    'action'   => 'query',
                    'list'     => 'search',
                    'srsearch' => $titulo,
                    'srlimit'  => 3,
                    'srprop'   => '',
                    'format'   => 'json',
                ]);

            $results = $search->json('query.search') ?? [];
            if (empty($results)) return null;

            $words  = array_filter(explode(' ', strtolower($titulo)), fn($w) => strlen($w) > 3);
            $chosen = null;
            foreach ($results as $res) {
                $artTitle = strtolower($res['title']);
                foreach ($words as $w) {
                    if (str_contains($artTitle, $w)) {
                        $chosen = $res['title'];
                        break 2;
                    }
                }
            }
            if (! $chosen) return null;

            $langs = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get('https://en.wikipedia.org/w/api.php', [
                    'action'  => 'query',
                    'titles'  => $chosen,
                    'prop'    => 'langlinks',
                    'lllang'  => 'es',
                    'format'  => 'json',
                ]);

            $pages = $langs->json('query.pages') ?? [];
            $page  = reset($pages);
            $ll    = $page['langlinks'][0] ?? null;

            if (! $ll) return null;

            return trim(preg_replace('/\s*\(.*\)$/', '', $ll['*']));

        } catch (\Exception) {
            return null;
        }
    }
}
