<?php

namespace App\Console\Commands;

use App\Models\Autor;
use App\Models\Libro;
use App\Models\Tema;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportGutenberg extends Command
{
    protected $signature   = 'books:import-gutenberg {--file=scripts/libros_es.json}';
    protected $description = 'Importa libros en español desde el JSON generado por gutenberg_import.py';

    public function handle(): int
    {
        $file = base_path($this->option('file'));

        if (! file_exists($file)) {
            $this->error("Archivo no encontrado: {$file}");
            return self::FAILURE;
        }

        $libros = json_decode(file_get_contents($file), true);
        $total  = count($libros);

        // ── Pre-análisis: qué se importaría ──────────────────────────────────
        $this->info("Libros en JSON: {$total}");
        $this->newLine();

        $aImportar  = [];
        $aSkip      = [];

        foreach ($libros as $datos) {
            if (Libro::where('fuente_id', $datos['fuente_id'])->exists()) {
                $aSkip[] = ['título' => $datos['titulo'], 'motivo' => 'fuente_id duplicado'];
                continue;
            }
            if ($this->tituloExiste($datos['titulo'])) {
                $aSkip[] = ['título' => $datos['titulo'], 'motivo' => 'título similar'];
                continue;
            }
            $aImportar[] = $datos;
        }

        $this->line("  <info>Nuevos a importar : " . count($aImportar) . "</info>");
        $this->line("  <comment>Skips (duplicados): " . count($aSkip) . "</comment>");
        $this->newLine();

        if (count($aSkip) > 0) {
            $this->line("  Libros que se saltarán:");
            foreach ($aSkip as $s) {
                $this->line("    <comment>SKIP</comment> {$s['título']}  <fg=gray>({$s['motivo']})</>");
            }
            $this->newLine();
        }

        if (empty($aImportar)) {
            $this->warn("Nada nuevo que importar.");
            return self::SUCCESS;
        }

        $this->line("  Libros que se importarán:");
        foreach ($aImportar as $d) {
            $autor = $d['autor']['nombre'] ?? '—';
            $this->line("    <info>+</info> {$d['titulo']}  <fg=gray>({$autor})</>");
        }
        $this->newLine();

        if (! $this->confirm('¿Proceder con la importación?')) {
            $this->info("Cancelado.");
            return self::SUCCESS;
        }

        $this->newLine();
        $ok      = 0;
        $errores = 0;

        foreach ($aImportar as $datos) {
            try {
                // Skip si ya existe por fuente_id
                if (Libro::where('fuente_id', $datos['fuente_id'])->exists()) {
                    $skip++;
                    continue;
                }

                // Skip si título demasiado similar a uno existente
                if ($this->tituloExiste($datos['titulo'])) {
                    $this->line("  <comment>SKIP</comment> {$datos['titulo']} (duplicado)");
                    $skip++;
                    continue;
                }

                DB::transaction(function () use ($datos, &$ok) {
                    // Autor
                    $autor = null;
                    if (! empty($datos['autor']['nombre'])) {
                        $autor = Autor::firstOrCreate(
                            ['nombre' => $datos['autor']['nombre']],
                            [
                                'nacimiento'    => $datos['autor']['nacimiento'] ?? null,
                                'fallecimiento' => $datos['autor']['fallecimiento'] ?? null,
                            ]
                        );
                    }

                    // Libro
                    $libro = Libro::create([
                        'titulo'           => $datos['titulo'],
                        'primer_parrafo'   => $datos['primer_parrafo'],
                        'idioma_original'  => $datos['idioma_original'] ?? 'es',
                        'anio_publicacion' => $datos['anio_publicacion'] ?? null,
                        'portada_url'      => $datos['portada_url'] ?? null,
                        'fuente'           => 'gutenberg',
                        'fuente_id'        => $datos['fuente_id'],
                        'autor_id'         => $autor?->id,
                        'activo'           => true,
                    ]);

                    // Temas
                    if (! empty($datos['subjects'])) {
                        foreach ($datos['subjects'] as $subject) {
                            $tema = Tema::firstOrCreate(['nombre' => $subject]);
                            $libro->temas()->syncWithoutDetaching($tema->id);
                        }
                    }

                    $this->line("  <info>OK</info> {$libro->titulo}");
                    $ok++;
                });

            } catch (\Exception $e) {
                $this->line("  <error>ERROR</error> {$datos['titulo']}: {$e->getMessage()}");
                $errores++;
            }
        }

        $this->info("Importados: {$ok} | Errores: {$errores}");
        return self::SUCCESS;
    }

    private function tituloExiste(string $titulo): bool
    {
        $tituloNorm = mb_strtolower(trim($titulo));

        return Libro::select('titulo', 'titulo_es')->get()->contains(function ($libro) use ($tituloNorm) {
            foreach (array_filter([$libro->titulo, $libro->titulo_es]) as $t) {
                similar_text($tituloNorm, mb_strtolower($t), $pct);
                if ($pct >= 85) return true;
            }
            return false;
        });
    }
}
