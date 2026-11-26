<?php

namespace App\Console\Commands;

use App\Models\MovimientoLiterario;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ExpandMovimientos extends Command
{
    protected $signature = 'movimientos:expand
                            {--dry-run : Mostrar cambios sin guardar}
                            {--seed : Insertar/actualizar el catálogo completo de movimientos}';

    protected $description = 'Expande y enriquece los movimientos literarios con datos de Qwen vía Ollama';

    private array $catalogo = [
        ['Épica antigua y clásica',         'Hasta siglo V',       -800,  500,  'universal'],
        ['Literatura medieval',              'Siglos V-XV',          500, 1450,  'universal'],
        ['Renacimiento',                     'Siglos XV-XVI',       1400, 1600,  'universal'],
        ['Siglo de Oro español',             'Siglos XVI-XVII',     1500, 1700,  'hispanico'],
        ['Picaresca',                        'Siglos XVI-XVII',     1550, 1650,  'hispanico'],
        ['Barroco',                          'Siglo XVII',          1600, 1700,  'universal'],
        ['Clasicismo francés',               'Siglo XVII',          1630, 1715,  'frances'],
        ['Ilustración',                      'Siglo XVIII',         1700, 1800,  'universal'],
        ['Prerromanticismo',                 'Finales siglo XVIII', 1760, 1800,  'universal'],
        ['Romanticismo',                     '1800-1860',           1800, 1860,  'universal'],
        ['Romanticismo hispano',             '1830-1870',           1830, 1870,  'hispanico'],
        ['Costumbrismo',                     '1830-1875',           1830, 1875,  'hispanico'],
        ['Literatura gótica',                '1760-1900',           1760, 1900,  'anglosaxon'],
        ['Realismo',                         '1850-1895',           1850, 1895,  'universal'],
        ['Realismo ruso',                    '1850-1900',           1850, 1900,  'universal'],
        ['Naturalismo',                      '1870-1900',           1870, 1900,  'universal'],
        ['Parnasianismo y Simbolismo',       '1860-1910',           1860, 1910,  'frances'],
        ['Generación del 98',               '1898-1930',           1898, 1930,  'hispanico'],
        ['Modernismo hispanoamericano',      '1880-1920',           1880, 1920,  'hispanico'],
        ['Literatura victoriana',            '1837-1901',           1837, 1901,  'anglosaxon'],
        ['Decadentismo',                     '1880-1910',           1880, 1910,  'universal'],
        ['Modernismo anglosajón',            '1890-1940',           1890, 1940,  'anglosaxon'],
        ['Ciencia ficción clásica',          '1818-1950',           1818, 1950,  'universal'],
        ['Vanguardias',                      '1910-1940',           1910, 1940,  'universal'],
        ['Generación del 27',               '1920-1940',           1920, 1940,  'hispanico'],
        ['Generación Perdida',               '1920-1940',           1920, 1940,  'anglosaxon'],
        ['Existencialismo',                  '1940-1965',           1940, 1965,  'universal'],
        ['Boom Latinoamericano',             '1960-1980',           1960, 1980,  'hispanico'],
        ['Realismo mágico',                  '1950-1990',           1950, 1990,  'hispanico'],
        ['Nueva narrativa hispana',          '1980-presente',       1980, 2030,  'hispanico'],
    ];

    public function handle(): int
    {
        if ($this->option('seed')) {
            return $this->runSeed();
        }

        if (! $this->usarGroq() && ! $this->checkOllama()) {
            $this->error('Ni GROQ_API_KEY ni Ollama disponibles. Abórtando.');
            return self::FAILURE;
        }

        $backend = $this->usarGroq() ? 'Groq (llama-3.1-8b-instant)' : 'Ollama (qwen3.5:9b)';
        $this->info("Backend: {$backend}");

        return $this->runEnrich();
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

    private function usarGroq(): bool
    {
        return (bool) config('services.groq.key');
    }

    private function runSeed(): int
    {
        $this->info('Sembrando catálogo de movimientos literarios...');

        $insertados = 0;
        $actualizados = 0;

        foreach ($this->catalogo as [$nombre, $periodo, $inicio, $fin, $ambito]) {
            $movimiento = MovimientoLiterario::firstOrNew(['nombre' => $nombre]);
            $esNuevo = ! $movimiento->exists;

            $movimiento->periodo       = $periodo;
            $movimiento->periodo_inicio = $inicio;
            $movimiento->periodo_fin   = $fin;
            $movimiento->ambito        = $ambito;

            if ($this->option('dry-run')) {
                $accion = $esNuevo ? '<fg=green>INSERTAR</>' : '<fg=yellow>ACTUALIZAR</>';
                $this->line("  {$accion} {$nombre} ({$periodo}, {$ambito})");
            } else {
                $movimiento->save();
            }

            $esNuevo ? $insertados++ : $actualizados++;
        }

        if ($this->option('dry-run')) {
            $this->warn("Dry-run: no se han guardado cambios. Insertaría {$insertados}, actualizaría {$actualizados}.");
        } else {
            $this->info("Listo. Insertados: {$insertados} | Actualizados: {$actualizados}");
        }

        return self::SUCCESS;
    }

    private function runEnrich(): int
    {
        $movimientos = MovimientoLiterario::where(function ($q) {
            $q->whereNull('obras_clave')
              ->orWhereNull('periodo_inicio')
              ->orWhereNull('periodo_fin')
              ->orWhereNull('ambito')
              ->orWhereNull('descripcion')
              ->orWhereNull('contexto_historico');
        })->get();

        if ($movimientos->isEmpty()) {
            $this->info('Todos los movimientos ya están enriquecidos.');
            return self::SUCCESS;
        }

        $this->info("Enriqueciendo {$movimientos->count()} movimientos con Qwen...");

        $bar = $this->output->createProgressBar($movimientos->count());
        $bar->start();

        $enriquecidos = 0;
        $errores      = 0;

        foreach ($movimientos as $movimiento) {
            $bar->advance();

            $datos = $this->usarGroq()
                ? $this->consultarGroq($movimiento)
                : $this->consultarQwen($movimiento);

            if ($datos === null) {
                $errores++;
                continue;
            }

            if ($this->option('dry-run')) {
                $this->newLine();
                $this->line("  [dry-run] {$movimiento->nombre}: " . json_encode($datos, JSON_UNESCAPED_UNICODE));
                continue;
            }

            // Solo actualizar campos que están a null
            if (is_null($movimiento->periodo_inicio) && isset($datos['inicio'])) {
                $movimiento->periodo_inicio = (int) $datos['inicio'];
            }
            if (is_null($movimiento->periodo_fin) && isset($datos['fin'])) {
                $movimiento->periodo_fin = (int) $datos['fin'];
            }
            if (is_null($movimiento->ambito) && isset($datos['ambito'])) {
                $movimiento->ambito = $datos['ambito'];
            }
            if (is_null($movimiento->obras_clave) && isset($datos['obras_clave'])) {
                $movimiento->obras_clave = json_encode($datos['obras_clave'], JSON_UNESCAPED_UNICODE);
            }
            if (is_null($movimiento->autores_clave) && isset($datos['autores_clave'])) {
                $movimiento->autores_clave = json_encode($datos['autores_clave'], JSON_UNESCAPED_UNICODE);
            }
            if (is_null($movimiento->descripcion) && isset($datos['descripcion'])) {
                $movimiento->descripcion = $datos['descripcion'];
            }
            if (is_null($movimiento->contexto_historico) && isset($datos['contexto_historico'])) {
                $movimiento->contexto_historico = $datos['contexto_historico'];
            }

            $movimiento->save();
            $enriquecidos++;
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Enriquecidos', 'Errores'],
            [[$enriquecidos, $errores]]
        );

        return self::SUCCESS;
    }

    private function consultarQwen(MovimientoLiterario $movimiento): ?array
    {
        $camposStr = $this->camposFaltantesStr($movimiento);

        $prompt = <<<PROMPT
/no_think
Eres un experto en historia de la literatura. Responde SOLO con un objeto JSON, sin texto adicional.

Movimiento literario: "{$movimiento->nombre}"
Periodo conocido: "{$movimiento->periodo}"

Proporciona los siguientes campos:
- {$camposStr}

Responde SOLO con JSON válido.
PROMPT;

        try {
            $response = Http::timeout(120)->post('http://localhost:11434/api/generate', [
                'model'  => 'qwen3.5:9b',
                'prompt' => $prompt,
                'stream' => false,
                'options' => ['temperature' => 0.1],
            ]);

            if (! $response->successful()) {
                return null;
            }

            $texto = $response->json('response') ?? '';

            if (! preg_match('/\{.*\}/s', $texto, $matches)) {
                return null;
            }

            $datos = json_decode($matches[0], true);

            return is_array($datos) ? $datos : null;
        } catch (\Exception) {
            return null;
        }
    }

    private function camposFaltantesStr(MovimientoLiterario $movimiento): string
    {
        $campos = [];
        if (is_null($movimiento->periodo_inicio))   $campos[] = '"inicio": año numérico de inicio (negativo si es a.C.)';
        if (is_null($movimiento->periodo_fin))       $campos[] = '"fin": año numérico de fin';
        if (is_null($movimiento->ambito))            $campos[] = '"ambito": uno de hispanico|anglosaxon|frances|ruso|aleman|universal';
        if (is_null($movimiento->obras_clave))       $campos[] = '"obras_clave": array de 3-5 títulos representativos';
        if (is_null($movimiento->autores_clave))     $campos[] = '"autores_clave": array de 3-5 autores principales';
        if (is_null($movimiento->descripcion))       $campos[] = '"descripcion": 2-3 frases describiendo el movimiento';
        if (is_null($movimiento->contexto_historico)) $campos[] = '"contexto_historico": 2-3 frases sobre el contexto histórico y social';

        return implode("\n- ", $campos);
    }

    private function consultarGroq(MovimientoLiterario $movimiento): ?array
    {
        $camposStr = $this->camposFaltantesStr($movimiento);

        $systemPrompt = 'Eres un experto en historia de la literatura. Responde SOLO con un objeto JSON válido, sin texto adicional, sin markdown.';
        $userPrompt   = <<<PROMPT
Movimiento literario: "{$movimiento->nombre}"
Periodo conocido: "{$movimiento->periodo}"

Proporciona los siguientes campos:
- {$camposStr}

Responde SOLO con JSON válido.
PROMPT;

        try {
            $response = Http::timeout(30)
                ->withToken(config('services.groq.key'))
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model'       => 'llama-3.1-8b-instant',
                    'temperature' => 0.1,
                    'messages'    => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user',   'content' => $userPrompt],
                    ],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $texto = $response->json('choices.0.message.content') ?? '';

            if (! preg_match('/\{.*\}/s', $texto, $matches)) {
                return null;
            }

            $datos = json_decode($matches[0], true);
            if (! is_array($datos)) {
                return null;
            }

            // Si Groq envuelve todo bajo una clave padre (ej. {"Romanticismo": {...}}), desenvuelve
            $camposEsperados = ['obras_clave', 'autores_clave', 'inicio', 'fin', 'ambito'];
            $tieneDirectos = array_intersect($camposEsperados, array_keys($datos));
            if (empty($tieneDirectos) && count($datos) === 1) {
                $datos = reset($datos);
            }

            return is_array($datos) ? $datos : null;

        } catch (\Exception) {
            return null;
        }
    }
}
