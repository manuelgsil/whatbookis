<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $temas = [
        ['id' => 1,  'nombre' => 'Ficción',                  'categoria' => 'ficcion'],
        ['id' => 2,  'nombre' => 'Misterio y detectives',    'categoria' => 'misterio'],
        ['id' => 3,  'nombre' => 'Aventura',                 'categoria' => 'aventura'],
        ['id' => 4,  'nombre' => 'Ciencia ficción',          'categoria' => 'ciencia_ficcion'],
        ['id' => 5,  'nombre' => 'Terror y gótico',          'categoria' => 'terror'],
        ['id' => 6,  'nombre' => 'Fantasía',                 'categoria' => 'fantasia'],
        ['id' => 7,  'nombre' => 'Romance y sentimental',    'categoria' => 'romance'],
        ['id' => 8,  'nombre' => 'Histórica',                'categoria' => 'historico'],
        ['id' => 9,  'nombre' => 'Poesía',                   'categoria' => 'poesia'],
        ['id' => 10, 'nombre' => 'Teatro',                   'categoria' => 'drama'],
        ['id' => 11, 'nombre' => 'Humor y sátira',           'categoria' => 'humor'],
        ['id' => 12, 'nombre' => 'Infantil y juvenil',       'categoria' => 'infantil'],
        ['id' => 13, 'nombre' => 'Espionaje y thriller',     'categoria' => 'espionaje'],
        ['id' => 14, 'nombre' => 'Épica y mitología',        'categoria' => 'epica'],
        ['id' => 15, 'nombre' => 'Novela de formación',      'categoria' => 'formacion'],
        ['id' => 16, 'nombre' => 'Realismo social',          'categoria' => 'realismo_social'],
        ['id' => 17, 'nombre' => 'Filosofía y ensayo',       'categoria' => 'filosofia'],
        ['id' => 18, 'nombre' => 'Autobiografía y memorias', 'categoria' => 'biografia'],
    ];

    private array $mapaCategoria = [
        'ficcion'         => 1,
        'misterio'        => 2,
        'aventura'        => 3,
        'ciencia_ficcion' => 4,
        'terror'          => 5,
        'romance'         => 7,
        'historico'       => 8,
        'poesia'          => 9,
        'drama'           => 10,
        'humor'           => 11,
        'infantil'        => 12,
        'filosofia'       => 17,
        'biografia'       => 18,
        'no_ficcion'      => 1,
    ];

    public function up(): void
    {
        // 1. Guardar en PHP todas las relaciones libro→categoría antes de tocar nada
        $relaciones = DB::table('libro_tema')
            ->join('temas', 'temas.id', '=', 'libro_tema.tema_id')
            ->whereIn('temas.categoria', array_keys($this->mapaCategoria))
            ->select('libro_tema.libro_id', 'temas.categoria')
            ->distinct()
            ->get()
            ->map(fn ($r) => [
                'libro_id' => $r->libro_id,
                'tema_id'  => $this->mapaCategoria[$r->categoria],
            ])
            ->unique(fn ($r) => $r['libro_id'] . '-' . $r['tema_id'])
            ->values()
            ->toArray();

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // 2. Limpiar todo
        DB::table('libro_tema')->delete();
        DB::table('temas')->delete();

        // 3. Convertir categoria a varchar e insertar los 18 temas limpios
        DB::statement("ALTER TABLE temas MODIFY COLUMN categoria VARCHAR(30) NULL");
        DB::table('temas')->insert($this->temas);

        // 4. Reinsertar relaciones libro_tema
        foreach (array_chunk($relaciones, 500) as $chunk) {
            DB::table('libro_tema')->insert($chunk);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        throw new \RuntimeException('Esta migración no es reversible.');
    }
};
