<?php

namespace App\Console\Commands;

use App\Models\Libro;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class EnrichBooksDifficulty extends Command
{
    protected $signature = 'books:difficulty
                            {--limit=100 : Número de libros a procesar}
                            {--all : Procesar todos los libros sin límite}';

    protected $description = 'Estima la dificultad (1-5) de libros según popularidad: Goodreads + Wikipedia EN + Wikipedia ES';

    public function handle(): int
    {
        $query = Libro::where('activo', true)
            ->whereNull('dificultad')
            ->with('autor');

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $libros = $query->get();

        if ($libros->isEmpty()) {
            $this->info('No hay libros pendientes.');
            return self::SUCCESS;
        }

        $this->info("Procesando {$libros->count()} libros...");
        $bar = $this->output->createProgressBar($libros->count());
        $bar->start();

        $scores = [];

        foreach ($libros as $libro) {
            $titulo    = $this->limpiarTitulo($libro->titulo);
            $autor     = $this->limpiarAutor($libro->autor?->nombre ?? '');
            $esEspanol = $libro->idioma_original === 'es';

            $grRatings = $this->goodreadsRatings($titulo, $autor);

            $wikiLangs = 0;
            $tituloEs  = null;
            if (! $esEspanol) {
                [$wikiLangs, $tituloEs] = $this->wikiEnData($titulo);
            }

            $esSize = $this->wikiEsSize(
                $tituloEs ?? $titulo,
                $esEspanol ? $autor : ''
            );

            // Guardar titulo_es si está vacío y lo encontramos en Wikipedia
            if ($tituloEs && empty($libro->titulo_es)) {
                $libro->titulo_es = $tituloEs;
                $libro->save();
            }

            $scores[$libro->id] = [
                'gr'   => log10($grRatings + 1),
                'wiki' => log10($wikiLangs + 1),
                'es'   => log10($esSize + 1),
            ];

            $bar->advance();
            usleep(800000);
        }

        $bar->finish();
        $this->newLine();

        // Calcular score ponderado: 35% GR + 45% WikiEN + 20% WikiES
        $puntuaciones = [];
        foreach ($scores as $id => $s) {
            $puntuaciones[$id] = 0.35 * $s['gr'] + 0.45 * $s['wiki'] + 0.20 * $s['es'];
        }

        $pmin = min($puntuaciones);
        $pmax = max($puntuaciones);

        $asignados = 0;
        $errores   = 0;

        foreach ($libros as $libro) {
            $score = $puntuaciones[$libro->id] ?? null;
            if ($score === null) { $errores++; continue; }

            $dificultad = ($pmax > $pmin)
                ? (int) round(1 + 4 * ($pmax - $score) / ($pmax - $pmin))
                : 3;

            $dificultad = max(1, min(5, $dificultad));
            $libro->dificultad = $dificultad;
            $libro->save();
            $asignados++;
        }

        $this->newLine();
        $this->table(
            ['Asignados', 'Errores'],
            [[$asignados, $errores]]
        );

        return self::SUCCESS;
    }

    private function limpiarTitulo(string $titulo): string
    {
        // Quitar subtítulos, tomos, volúmenes
        $titulo = preg_replace('/\s*[-:,]\s*(tomo|vol|volume|part|book|complete)\s*.*$/i', '', $titulo);
        $titulo = preg_replace('/\s*\(.*\)$/', '', $titulo);
        return trim($titulo);
    }

    private function limpiarAutor(string $autor): string
    {
        // "Apellido, Nombre" → "Nombre Apellido"
        if (str_contains($autor, ',')) {
            [$apellido, $nombre] = array_map('trim', explode(',', $autor, 2));
            return trim("$nombre $apellido");
        }
        return $autor;
    }

    // Goodreads: buscar y devolver el máximo de ratings encontrado
    private function goodreadsRatings(string $titulo, string $autor): int
    {
        $query = rawurlencode($titulo . ($autor ? ' ' . $autor : ''));

        for ($intento = 0; $intento < 2; $intento++) {
            try {
                $r = Http::timeout(20)
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                    ->get("https://www.goodreads.com/search?q={$query}&search_type=books");

                if (! $r->successful()) break;

                preg_match_all('/<div id="(\d+)" class="u-anchorTarget">/', $r->body(), $ids);
                preg_match_all('/([\d,]+) ratings/', $r->body(), $ratingsMatches);

                $max = 0;
                foreach ($ratingsMatches[1] as $rat) {
                    $n = (int) str_replace(',', '', $rat);
                    if ($n > $max) $max = $n;
                }
                return $max;

            } catch (\Exception) {
                sleep(3);
            }
        }

        return 0;
    }

    // Wikipedia EN: [langlinks count, titulo_es]
    private function wikiEnData(string $titulo): array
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
            if (empty($results)) return [0, null];

            // El artículo encontrado debe compartir al menos una palabra larga con el título
            $tituloWords = array_filter(explode(' ', strtolower($titulo)), fn($w) => strlen($w) > 3);
            $chosen = null;
            foreach ($results as $res) {
                $artTitle = strtolower($res['title']);
                foreach ($tituloWords as $w) {
                    if (str_contains($artTitle, $w)) {
                        $chosen = $res['title'];
                        break 2;
                    }
                }
            }
            if (! $chosen) return [0, null];

            // Obtener langlinks totales + el interwiki ES (título en español)
            $langs = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get('https://en.wikipedia.org/w/api.php', [
                    'action'  => 'query',
                    'titles'  => $chosen,
                    'prop'    => 'langlinks',
                    'lllimit' => 500,
                    'format'  => 'json',
                ]);

            $pages    = $langs->json('query.pages') ?? [];
            $page     = reset($pages);
            $allLangs = $page['langlinks'] ?? [];

            $tituloEs = null;
            foreach ($allLangs as $ll) {
                if ($ll['lang'] === 'es') {
                    // Limpiar "(novela)", "(obra)", etc.
                    $tituloEs = trim(preg_replace('/\s*\(.*\)$/', '', $ll['*']));
                    break;
                }
            }

            return [count($allLangs), $tituloEs];

        } catch (\Exception) {
            return [0, null];
        }
    }

    // Wikipedia ES: tamaño del artículo en español
    private function wikiEsSize(string $titulo, string $autor = ''): int
    {
        $query = $titulo . ($autor ? ' ' . $autor : '');
        try {
            $r = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get('https://es.wikipedia.org/w/api.php', [
                    'action'   => 'query',
                    'list'     => 'search',
                    'srsearch' => $query,
                    'srlimit'  => 1,
                    'srprop'   => 'size',
                    'format'   => 'json',
                ]);

            $results = $r->json('query.search') ?? [];
            return $results[0]['size'] ?? 0;

        } catch (\Exception) {
            return 0;
        }
    }
}
