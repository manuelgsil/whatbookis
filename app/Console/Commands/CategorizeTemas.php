<?php

namespace App\Console\Commands;

use App\Models\Tema;
use Illuminate\Console\Command;

class CategorizeTemas extends Command
{
    protected $signature   = 'temas:categorizar';
    protected $description = 'Asigna categorías a los temas por reglas de palabras clave';

    // Palabras clave → categoría (orden importa: más específico primero)
    private array $reglas = [
        'ciencia_ficcion' => ['science fiction', 'space', 'dystop', 'utop', 'robot', 'alien', 'futur'],
        'misterio'        => ['detective', 'mystery', 'crime', 'murder', 'investigat', 'thriller', 'police', 'spy', 'noir'],
        'terror'          => ['horror', 'ghost', 'supernatural', 'gothic', 'vampire', 'monster'],
        'aventura'        => ['adventure', 'pirate', 'treasure', 'voyage', 'quest', 'exploration', 'sea', 'island'],
        'romance'         => ['romance', 'love stor', 'courtship', 'marriage -- fiction', 'domestic fiction'],
        'infantil'        => ["children", 'juvenile', 'fairy tale', 'fable', 'picture book', 'young adult'],
        'historico'       => ['historical', 'history', 'war -- fiction', 'revolution', 'medieval', 'ancient', 'victorian', 'civil war'],
        'humor'           => ['humor', 'satire', 'comic', 'wit', 'parody', 'humorous'],
        'poesia'          => ['poetry', 'poem', 'verse', 'epic poetry', 'sonnets', 'ballad'],
        'biografia'       => ['biography', 'autobiography', 'memoir', 'letters', 'diary'],
        'filosofia'       => ['philosophy', 'ethics', 'logic', 'metaphysics', 'political', 'economics'],
        'drama'           => ['drama', 'play', 'tragedy', 'theatrical'],
        'no_ficcion'      => ['essays', 'nonfiction', 'non-fiction', 'travel', 'nature', 'science', 'religion', 'spiritua'],
        'ficcion'         => ['fiction', 'novel', 'short stor'],
    ];

    public function handle(): int
    {
        $temas = Tema::whereNull('categoria')->get();
        $this->info("Temas sin categoría: {$temas->count()}");

        $asignados = 0;

        foreach ($temas as $tema) {
            $nombre = mb_strtolower($tema->nombre);
            $categoria = $this->detectarCategoria($nombre);

            if ($categoria) {
                $tema->update(['categoria' => $categoria]);
                $asignados++;
            }
        }

        $sinCategoria = Tema::whereNull('categoria')->count();
        $this->info("Asignados: {$asignados} | Sin categoría: {$sinCategoria}");

        return self::SUCCESS;
    }

    private function detectarCategoria(string $nombre): ?string
    {
        foreach ($this->reglas as $categoria => $palabras) {
            foreach ($palabras as $palabra) {
                if (str_contains($nombre, $palabra)) {
                    return $categoria;
                }
            }
        }
        return null;
    }
}
