<?php

namespace App\Console\Commands;

use App\Models\Autor;
use App\Models\Libro;
use App\Models\Tema;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportStandardEbooks extends Command
{
    protected $signature = 'books:import-standard-ebooks
                            {--limit=50 : Número máximo de libros a importar por ejecución}
                            {--offset=0 : Repo desde el que empezar (para retomar)}';

    protected $description = 'Importa libros de Standard Ebooks desde sus repositorios de GitHub';

    private string $baseApi = 'https://api.github.com';
    private string $rawBase = 'https://raw.githubusercontent.com/standardebooks';

    public function handle(): int
    {
        $limit  = (int) $this->option('limit');
        $offset = (int) $this->option('offset');
        $token  = config('services.github.token');

        if (! $token) {
            $this->error('GITHUB_TOKEN no configurado en .env');
            return self::FAILURE;
        }

        $this->info("Obteniendo repositorios de Standard Ebooks...");
        $repos = $this->fetchRepos($token, $offset, $limit);
        $this->info("Repositorios a procesar: " . count($repos));

        $imported = 0;
        $skipped  = 0;

        foreach ($repos as $repo) {
            $repoName = $repo['name'];

            if (Libro::where('fuente_id', $repoName)->exists()) {
                $this->line("  <fg=yellow>SKIP</> {$repoName}");
                $skipped++;
                continue;
            }

            $this->line("  <fg=cyan>Procesando</> {$repoName}");

            $metadata = $this->fetchMetadata($repoName, $token);
            if (! $metadata) {
                $this->line("  <fg=red>ERROR</> No se pudo obtener metadata de {$repoName}");
                continue;
            }

            if (! $metadata['anio_publicacion']) {
                $metadata['anio_publicacion'] = $this->fetchAnioPublicacion($repoName, $token);
            }

            $primerParrafo = $this->fetchPrimerParrafo($repoName, $token);
            if (! $primerParrafo) {
                $this->line("  <fg=red>ERROR</> No se pudo extraer primer párrafo de {$repoName}");
                continue;
            }

            $this->saveLibro($repoName, $metadata, $primerParrafo);
            $imported++;
            $this->line("  <fg=green>OK</> {$metadata['titulo']}");
        }

        $this->newLine();
        $this->info("Importados: {$imported} | Saltados: {$skipped}");

        return self::SUCCESS;
    }

    private function fetchRepos(string $token, int $offset, int $limit): array
    {
        $repos   = [];
        $page    = 1;
        $perPage = 100;

        while (true) {
            $response = Http::withToken($token)
                ->withHeaders(['Accept' => 'application/vnd.github.v3+json'])
                ->get("{$this->baseApi}/orgs/standardebooks/repos", [
                    'per_page' => $perPage,
                    'page'     => $page,
                    'sort'     => 'full_name',
                    'direction' => 'asc',
                ]);

            if (! $response->ok()) {
                break;
            }

            $batch = $response->json();
            if (empty($batch)) {
                break;
            }

            $repos = array_merge($repos, $batch);
            $page++;

            if (count($repos) >= $offset + $limit) {
                break;
            }
        }

        return array_slice($repos, $offset, $limit);
    }

    private function fetchMetadata(string $repoName, string $token): ?array
    {
        $url = "{$this->rawBase}/{$repoName}/HEAD/src/epub/content.opf";

        $response = Http::withToken($token)->get($url);

        if (! $response->ok()) {
            return null;
        }

        return $this->parseOpf($response->body());
    }

    private function parseOpf(string $xml): ?array
    {
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($xml);

        if (! $doc) {
            return null;
        }

        $doc->registerXPathNamespace('dc', 'http://purl.org/dc/elements/1.1/');
        $doc->registerXPathNamespace('opf', 'http://www.idpf.org/2007/opf');

        $titulo  = (string) ($doc->xpath('//dc:title')[0] ?? '');
        $autor   = (string) ($doc->xpath('//dc:creator')[0] ?? '');
        $idioma  = (string) ($doc->xpath('//dc:language')[0] ?? 'en');
        $fecha   = (string) ($doc->xpath('//dc:date')[0] ?? '');
        $sinopsis = (string) ($doc->xpath('//dc:description')[0] ?? null);

        $temas = [];
        foreach ($doc->xpath('//dc:subject') as $subject) {
            $temas[] = (string) $subject;
        }

        // Año de publicación original (se:year.first-published), no el de la edición SE
        $anioOriginal = null;
        foreach ($doc->xpath('//opf:meta[@property="se:year.first-published"]') as $meta) {
            $anioOriginal = (int) (string) $meta;
            break;
        }

        return [
            'titulo'          => $titulo,
            'autor'           => $autor,
            'idioma_original' => substr($idioma, 0, 10),
            'anio_publicacion' => $anioOriginal,
            'sinopsis'        => $sinopsis ?: null,
            'temas'           => $temas,
        ];
    }

    private function fetchPrimerParrafo(string $repoName, string $token): ?string
    {
        // Listar archivos en src/epub/text/
        $response = Http::withToken($token)
            ->withHeaders(['Accept' => 'application/vnd.github.v3+json'])
            ->get("{$this->baseApi}/repos/standardebooks/{$repoName}/contents/src/epub/text");

        if (! $response->ok()) {
            return null;
        }

        $files = collect($response->json())
            ->filter(fn($f) => str_ends_with($f['name'], '.xhtml'))
            ->filter(fn($f) => ! in_array($f['name'], [
                'titlepage.xhtml', 'imprint.xhtml', 'colophon.xhtml',
                'uncopyright.xhtml', 'halftitlepage.xhtml', 'dedication.xhtml',
                'epigraph.xhtml', 'preface.xhtml', 'foreword.xhtml',
            ]))
            ->sortBy('name')
            ->values();

        if ($files->isEmpty()) {
            return null;
        }

        $firstFile = $files->first();
        $rawUrl = "{$this->rawBase}/{$repoName}/HEAD/src/epub/text/{$firstFile['name']}";

        $response = Http::withToken($token)->get($rawUrl);
        if (! $response->ok()) {
            return null;
        }

        return $this->extractPrimerParrafo($response->body());
    }

    private function extractPrimerParrafo(string $html): ?string
    {
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8">' . $html);

        $paragraphs = $doc->getElementsByTagName('p');

        foreach ($paragraphs as $p) {
            $text = trim($p->textContent);
            // Ignorar párrafos muy cortos (números de capítulo, títulos)
            if (mb_strlen($text) > 100) {
                return $text;
            }
        }

        return null;
    }

    private function fetchAnioPublicacion(string $repoName, string $token): ?int
    {
        $url = "{$this->rawBase}/{$repoName}/HEAD/src/epub/text/colophon.xhtml";
        $response = Http::withToken($token)->get($url);

        if (! $response->ok()) {
            return null;
        }

        // <time>1926</time> — primer <time> con solo un año de 4 dígitos
        if (preg_match('/<time[^>]*>(\d{4})<\/time>/', $response->body(), $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    private function saveLibro(string $repoName, array $metadata, string $primerParrafo): void
    {
        $autor = null;
        if ($metadata['autor']) {
            $autor = Autor::firstOrCreate(
                ['nombre' => $metadata['autor']],
                ['nombre' => $metadata['autor']]
            );
        }

        // repo: a-a-milne_winnie-the-pooh → ebooks/a-a-milne/winnie-the-pooh/downloads/cover.jpg
        [$autorSlug, $tituloSlug] = explode('_', $repoName, 2);
        $portadaUrl = "https://standardebooks.org/ebooks/{$autorSlug}/{$tituloSlug}/downloads/cover.jpg";

        $libro = Libro::create([
            'titulo'           => $metadata['titulo'],
            'primer_parrafo'   => $primerParrafo,
            'anio_publicacion' => $metadata['anio_publicacion'],
            'sinopsis'         => $metadata['sinopsis'],
            'portada_url'      => $portadaUrl,
            'idioma_original'  => $metadata['idioma_original'],
            'fuente'           => 'standard_ebooks',
            'fuente_id'        => $repoName,
            'autor_id'         => $autor?->id,
            'activo'           => true,
        ]);

        // Asociar temas
        foreach ($metadata['temas'] as $nombreTema) {
            $tema = Tema::firstOrCreate(
                ['nombre' => $nombreTema],
                ['nombre' => $nombreTema]
            );
            $libro->temas()->attach($tema->id);
        }
    }
}
