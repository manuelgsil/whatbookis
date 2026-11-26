<?php

namespace App\Console\Commands;

use App\Models\Libro;
use App\Models\MovimientoLiterario;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ClassifyBooks extends Command
{
    protected $signature = 'books:classify
                            {--limit=50 : Número de libros a procesar}
                            {--all : Procesar todos los libros sin límite}
                            {--reclassify : Reclasificar incluso si ya tienen movimiento}
                            {--screen : Descartar libros no literarios}
                            {--batch=30 : Libros por llamada al API}
                            {--dry-run : Genera JSON de resultados sin modificar la BD}';

    protected $description = 'Clasifica libros en lote asignando movimiento literario, corriente y es_canon';

    public function handle(): int
    {
        if (! $this->usarGroq() && ! $this->checkOllama()) {
            $this->error('Ni GROQ_API_KEY ni Ollama disponibles. Abórtando.');
            return self::FAILURE;
        }

        $backend = $this->usarGroq() ? 'Groq (llama-4-scout-17b)' : 'Ollama (qwen3.5:9b)';
        $this->info("Backend: {$backend}");

        $movimientos = MovimientoLiterario::orderBy('nombre')->get();

        if ($movimientos->isEmpty()) {
            $this->error('No hay movimientos literarios. Ejecuta: php artisan movimientos:expand --seed');
            return self::FAILURE;
        }

        $query = Libro::where('activo', true)->with('autor');

        if (! $this->option('reclassify')) {
            $query->whereNull('corriente');
        }

        if (! $this->option('all')) {
            $query->limit((int) $this->option('limit'));
        }

        $libros = $query->get();

        if ($libros->isEmpty()) {
            $this->info('No hay libros pendientes de clasificar.');
            return self::SUCCESS;
        }

        $batchSize = max(1, (int) $this->option('batch'));
        $dryRun    = $this->option('dry-run');
        $screening = $this->option('screen');

        $this->info("Clasificando {$libros->count()} libros en lotes de {$batchSize}" . ($screening ? ' (con screening)' : '') . '...');

        $listaMovimientos = $movimientos->map(fn ($m) =>
            "{$m->nombre} (periodo: {$m->periodo}, ámbito: {$m->ambito})"
        )->implode("\n");

        $chunks      = $libros->chunk($batchSize);
        $bar         = $this->output->createProgressBar($chunks->count());
        $bar->start();

        $clasificados = 0;
        $descartados  = 0;
        $errores      = 0;
        $resultados   = [];

        foreach ($chunks as $chunk) {
            $respuestas = $this->llamarBatch($chunk, $listaMovimientos, $screening);

            foreach ($chunk as $libro) {
                $datos = $respuestas[$libro->id] ?? null;

                if ($datos === null) {
                    $errores++;
                    $resultados[] = [
                        'id'     => $libro->id,
                        'titulo' => $libro->titulo,
                        'autor'  => $libro->autor?->nombre,
                        'anio'   => $libro->anio_publicacion,
                        'error'  => 'Sin respuesta del API',
                    ];
                    continue;
                }

                // Resolver movimiento contra nuestra lista
                $nombreIa        = $datos['movimiento'] ?? null;
                $movimientoMatch = null;
                if ($nombreIa) {
                    $movimientoMatch = $movimientos->firstWhere('nombre', $nombreIa)
                        ?? MovimientoLiterario::whereRaw('LOWER(nombre) LIKE LOWER(?)', ["%{$nombreIa}%"])->first();
                }

                $resultados[] = [
                    'id'                  => $libro->id,
                    'titulo'              => $libro->titulo,
                    'autor'               => $libro->autor?->nombre,
                    'anio'                => $libro->anio_publicacion,
                    'idioma'              => $libro->idioma_original,
                    'apto'                => $datos['apto'] ?? true,
                    'motivo_descarte'     => $datos['motivo'] ?? null,
                    'movimiento_ia'       => $nombreIa,
                    'movimiento_resuelto' => $movimientoMatch?->nombre,
                    'corriente'           => $datos['corriente'] ?? null,
                    'es_canon'            => $datos['es_canon'] ?? null,
                ];

                if ($dryRun) {
                    ($datos['apto'] ?? true) ? $clasificados++ : $descartados++;
                    continue;
                }

                // ── Aplicar a BD ──────────────────────────────────────────
                if ($screening && ! ($datos['apto'] ?? true)) {
                    $libro->update([
                        'activo'          => false,
                        'motivo_descarte' => mb_substr('IA: ' . ($datos['motivo'] ?? 'No apto'), 0, 255),
                    ]);
                    $descartados++;
                    continue;
                }

                $actualizar = [];
                if ($movimientoMatch && ($this->option('reclassify') || is_null($libro->movimiento_literario_id))) {
                    $actualizar['movimiento_literario_id'] = $movimientoMatch->id;
                }
                if (isset($datos['corriente'])) {
                    $actualizar['corriente'] = mb_substr($datos['corriente'], 0, 80);
                }
                if (isset($datos['es_canon'])) {
                    $actualizar['es_canon'] = (bool) $datos['es_canon'];
                }

                if (! empty($actualizar)) {
                    $libro->update($actualizar);
                }

                $clasificados++;
            }

            $bar->advance();
            sleep(1); // pequeña pausa entre lotes para no saturar el rate limit
        }

        $bar->finish();
        $this->newLine(2);

        if (! empty($resultados)) {
            $filename = 'clasificacion_' . now()->format('Y-m-d_His') . '.json';
            $path     = storage_path("app/{$filename}");
            file_put_contents($path, json_encode($resultados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info("Resultados guardados en storage/app/{$filename}");
        }

        $headers = $screening
            ? ['Clasificados', 'Descartados (IA)', 'Errores']
            : ['Clasificados', 'Errores'];

        $row = $screening
            ? [$clasificados, $descartados, $errores]
            : [$clasificados, $errores];

        $this->table($headers, [$row]);

        return self::SUCCESS;
    }

    /**
     * Manda un lote de libros en una sola llamada y devuelve array indexado por libro_id.
     */
    private function llamarBatch(iterable $libros, string $listaMovimientos, bool $screening): array
    {
        $listaLibros = '';
        foreach ($libros as $libro) {
            $autor     = $libro->autor?->nombre ?? 'Desconocido';
            $anio      = $libro->anio_publicacion ?? '?';
            $idioma    = $libro->idioma_original ?? '?';
            $fragmento = mb_substr($libro->primer_parrafo ?? '', 0, 100);
            $listaLibros .= "- id:{$libro->id} | \"{$libro->titulo}\" | {$autor} | {$anio} | {$idioma} | \"{$fragmento}\"\n";
        }

        $screeningInstruccion = $screening
            ? "- Si un libro NO es literario (cocina, manual técnico, diccionario, catecismo, tratado científico/legal), devuelve {\"id\":N, \"apto\":false, \"motivo\":\"razón\"} para ese libro.\n"
            : '';

        $systemContent = <<<SYSTEM
Eres un experto en historia de la literatura mundial. Clasificas libros asignando movimiento literario, corriente temática y canonicidad académica.

MOVIMIENTOS DISPONIBLES (usa estos nombres exactos):
{$listaMovimientos}

REGLAS DE CLASIFICACIÓN DE MOVIMIENTOS:
- Clasifica por ESTILO LITERARIO y características formales, NO solo por fecha de publicación.
- "Literatura victoriana": ÚNICAMENTE autores BRITÁNICOS del período 1837-1901 cuya obra trata la sociedad victoriana: moral, hipocresía, clase media, industrialización. Ejemplos correctos: Dickens, George Eliot, Trollope, Wilkie Collins, Elizabeth Gaskell, Thomas Hardy, Charlotte Brontë. NO incluyas: autores norteamericanos, autores franceses, autores alemanes ni de ningún otro país no británico; autores que publican principalmente en el siglo XX aunque sean británicos.
- AUTORES AMERICANOS DEL SIGLO XIX: Mark Twain, Jack London, Henry James, Edith Wharton, Louisa May Alcott, Harriet Beecher Stowe → "Realismo" (realismo americano). Dashiell Hammett, Raymond Chandler, Edgar Rice Burroughs → "Generación Perdida".
- AUTORES BRITÁNICOS DEL SIGLO XX: G.K. Chesterton, Ford Madox Ford, Georgette Heyer, Freeman Wills Crofts, H.G. Wells (obras del XX), E. Nesbit → "Modernismo anglosajón".
- H.G. Wells, Jules Verne, Mary Shelley → "Ciencia ficción clásica" si la obra es sci-fi o fantástica.
- Maurice Leblanc, Guy de Maupassant → "Naturalismo" o "Parnasianismo y Simbolismo" según la obra (son FRANCESES, nunca victorianos).
- "Modernismo anglosajón" incluye la Edad de Oro del detective (1920-1950): Agatha Christie, Dorothy Sayers, John Buchan, Freeman Wills Crofts, Georgette Heyer. También: Huxley, D.H. Lawrence, Virginia Woolf, E.M. Forster, G.K. Chesterton.
- "Modernismo anglosajón": experimentación formal, stream of consciousness, fragmentación narrativa. Ejemplos: Joyce, Woolf, Eliot (T.S.), Faulkner, Pound. NO confundir con autores simplemente modernos.
- "Realismo": representación objetiva de la sociedad burguesa, psicología de personajes, crítica social. Balzac, Flaubert, Stendhal, Galdós, Clarín.
- "Romanticismo": emoción sobre razón, naturaleza, individuo heroico, evasión histórica. NO es sinónimo de novela romántica (love story).
- "Ciencia ficción clásica": obras fundacionales del género (Verne, Wells, Shelley). Para ciencia ficción del siglo XX usa el movimiento más adecuado o "fuera_de_lista".
- "Generación del 98": autores españoles post-desastre colonial (Unamuno, Azorín, Baroja, Valle-Inclán).
- "Boom Latinoamericano": narrativa hispanoamericana experimental 1960-1980 (García Márquez, Vargas Llosa, Cortázar, Fuentes, Donoso).

REGLA es_canon — pon true SOLO si el autor cumple AL MENOS DOS de estos criterios:
1. Premio Nobel de Literatura
2. Premio Cervantes (autores en español)
3. Aparece en el IB Prescribed Reading List o en la AP Literature list (bachillerato internacional / avanzado anglosajón)
4. Obra anterior a 1900 estudiada universalmente en institutos y universidades
5. Considerado fundador o figura central de un movimiento literario reconocido académicamente

Si solo cumple uno o ninguno: es_canon = false.

Si un libro no encaja en ningún movimiento de la lista, asigna el que consideres más preciso académicamente y marca "fuera_de_lista": true.
{$screeningInstruccion}
Responde SIEMPRE con un array JSON válido, sin texto adicional ni markdown. Formato de cada objeto:
{"id": N, "apto": true, "movimiento": "nombre exacto o propio", "fuera_de_lista": false, "corriente": "sub-movimiento o género específico (máx 80 chars)", "es_canon": false}
SYSTEM;

        $userContent = <<<USER
Clasifica los siguientes libros. Devuelve un array JSON con un objeto por cada id:

{$listaLibros}
USER;

        $prompt = $systemContent . "\n<<<SYSTEM_END>>>\n" . $userContent;

        $texto = $this->usarGroq()
            ? $this->llamarGroqRaw($prompt)
            : $this->llamarOllamaRaw($prompt);

        if ($texto === null) {
            return [];
        }

        // Extraer el array JSON de la respuesta
        if (! preg_match('/\[.*\]/s', $texto, $matches)) {
            return [];
        }

        $array = json_decode($matches[0], true);
        if (! is_array($array)) {
            return [];
        }

        // Indexar por id
        $resultado = [];
        foreach ($array as $item) {
            if (isset($item['id'])) {
                $resultado[(int) $item['id']] = $item;
            }
        }

        return $resultado;
    }

    private function llamarGroqRaw(string $prompt): ?string
    {
        // El prompt viene dividido en system|user por el separador <<<SYSTEM_END>>>
        [$systemContent, $userContent] = array_pad(explode('<<<SYSTEM_END>>>', $prompt, 2), 2, $prompt);

        try {
            $response = Http::timeout(60)
                ->withToken(config('services.groq.key'))
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model'       => 'meta-llama/llama-4-scout-17b-16e-instruct',
                    'temperature' => 0.1,
                    'messages'    => [
                        ['role' => 'system', 'content' => trim($systemContent)],
                        ['role' => 'user',   'content' => trim($userContent)],
                    ],
                ]);

            if ($response->status() === 429) {
                sleep(10);
                $response = Http::timeout(60)
                    ->withToken(config('services.groq.key'))
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model'       => 'meta-llama/llama-4-scout-17b-16e-instruct',
                        'temperature' => 0.1,
                        'messages'    => [
                            ['role' => 'system', 'content' => 'Eres un experto en historia de la literatura. Responde SOLO con JSON válido, sin texto adicional ni markdown.'],
                            ['role' => 'user',   'content' => $prompt],
                        ],
                    ]);
            }

            return $response->successful()
                ? ($response->json('choices.0.message.content') ?? null)
                : null;

        } catch (\Exception) {
            return null;
        }
    }

    private function llamarOllamaRaw(string $prompt): ?string
    {
        try {
            $response = Http::timeout(120)->post('http://localhost:11434/api/generate', [
                'model'   => 'qwen3.5:9b',
                'prompt'  => "/no_think\n{$prompt}",
                'stream'  => false,
                'options' => ['temperature' => 0.1],
            ]);

            return $response->successful()
                ? ($response->json('response') ?? null)
                : null;
        } catch (\Exception) {
            return null;
        }
    }

    private function checkOllama(): bool
    {
        try {
            return Http::timeout(3)->get('http://localhost:11434')->successful();
        } catch (\Exception) {
            return false;
        }
    }

    private function usarGroq(): bool
    {
        return (bool) config('services.groq.key');
    }
}
