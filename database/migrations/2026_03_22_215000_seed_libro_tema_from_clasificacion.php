<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Mapeo corriente → tema_id (18 temas limpios)
    // 1=Ficción, 2=Misterio, 3=Aventura, 4=CienciaFicción, 5=Terror, 6=Fantasía
    // 7=Romance, 8=Histórica, 9=Poesía, 10=Teatro, 11=Humor, 12=Infantil
    // 13=Espionaje, 14=Épica, 15=Formación, 16=RealismoSocial, 17=Filosofía, 18=Autobiografía
    private array $mapa = [
        // Misterio y detectives (2)
        'misterio'                    => [2],
        'misterio y suspense'         => [2],
        'misterio y detectives'       => [2],
        'novela de misterio'          => [2],
        'novela policial'             => [2],
        'novela negra'                => [2],
        'novela detectivesca'         => [2],
        'detectives'                  => [2],
        'cuentos de detectives'       => [2],
        'novela criminal'             => [2],

        // Aventura (3)
        'aventuras'                   => [3],
        'aventuras y acción'          => [3],
        'aventuras y viajes'          => [3, 8],
        'aventuras en la selva'       => [3],
        'aventuras en otros mundos'   => [3, 6],
        'aventuras espaciales'        => [3, 4],
        'aventuras históricas'        => [3, 8],
        'aventuras y romance'         => [3, 7],
        'fantasías y aventuras'       => [3, 6],
        'novela de aventuras'         => [3],
        'novela de piratas'           => [3],
        'novela de viajes'            => [3],

        // Ciencia ficción (4)
        'ciencia ficción'             => [4],
        'ciencia ficción clásica'     => [4],
        'ciencia ficción filosófica'  => [4, 17],
        'distopía'                    => [4],
        'utopía'                      => [4],
        'novela distópica'            => [4],
        'novela utópica'              => [4],
        'novela de anticipación'      => [4],
        'novela científica'           => [4],

        // Terror y gótico (5)
        'terror'                      => [5],
        'novela gótica'               => [5],
        'cuento de terror'            => [5],
        'cuentos de terror'           => [5],
        'literatura de terror'        => [5],
        'novela de terror'            => [5],
        'literatura gótica'           => [5],
        'horror'                      => [5],

        // Fantasía (6)
        'fantasía'                    => [6],
        'fantasía épica'              => [6],
        'fantasía infantil'           => [6, 12],
        'novela fantástica'           => [6],
        'cuento fantástico'           => [6],
        'cuentos de hadas'            => [6, 12],
        'leyendas'                    => [6],
        'cuentos y leyendas'          => [6],
        'mitología'                   => [6, 14],
        'novela de fantasía'          => [6],

        // Romance y sentimental (7)
        'romance'                     => [7],
        'novela sentimental'          => [7],
        'novela romántica'            => [7],
        'drama romántico'             => [7, 10],
        'cuento romántico'            => [7],
        'novela de amor'              => [7],

        // Histórica (8)
        'novela histórica'            => [8],
        'novela histórica romántica'  => [8, 7],
        'crónica histórica'           => [8],
        'crónica de viaje'            => [8],
        'historia'                    => [8],
        'novela de época'             => [8],
        'relato histórico'            => [8],

        // Poesía (9)
        'poesía'                      => [9],
        'poesía lírica'               => [9],
        'poesía épica'                => [9, 14],
        'poesía romántica'            => [9],
        'poesía modernista'           => [9],
        'poesía social'               => [9],
        'antología poética'           => [9],
        'ensayo poético'              => [9],
        'poesía simbolista'           => [9],
        'poesía vanguardista'         => [9],

        // Teatro (10)
        'teatro'                      => [10],
        'drama'                       => [10],
        'comedia'                     => [10, 11],
        'tragedia'                    => [10],
        'teatro social'               => [10],
        'teatro isabelino'            => [10],
        'teatro realista'             => [10],
        'teatro modernista'           => [10],
        'esperpento'                  => [10],
        'tragedia griega'             => [10, 14],
        'comedia satírica'            => [10, 11],
        'comedia y sátira'            => [10, 11],
        'drama poético'               => [10, 9],

        // Humor y sátira (11)
        'humor'                       => [11],
        'sátira'                      => [11],
        'sátira social'               => [11],
        'novela humorística'          => [11],
        'cuento humorístico'          => [11],
        'diccionario satírico'        => [11],
        'novela satírica'             => [11],

        // Infantil y juvenil (12)
        'literatura infantil'         => [12],
        'novela infantil'             => [12],
        'cuento infantil'             => [12],
        'juvenil'                     => [12],
        'cuento infantil modernista'  => [12],
        'literatura juvenil'          => [12],

        // Espionaje y thriller (13)
        'espionaje'                   => [13],
        'novela de espionaje'         => [13],
        'thriller'                    => [13],
        'thriller político'           => [13],

        // Épica y mitología (14)
        'épica'                       => [14],
        'epopeya'                     => [14],
        'poema épico'                 => [14, 9],
        'épica medieval'              => [14],
        'épica griega'                => [14],
        'folklore'                    => [14],

        // Novela de formación (15)
        'novela de formación'         => [15],
        'bildungsroman'               => [15],
        'novela de aprendizaje'       => [15],

        // Realismo social (16)
        'realismo social'             => [16],
        'novela social'               => [16],
        'costumbrismo'                => [16],
        'cuadro de costumbres'        => [16],
        'cuento costumbrista'         => [16],
        'novela de costumbres'        => [16],
        'cuentos costumbristas'       => [16],
        'novela costumbrista'         => [16],
        'novela obrera'               => [16],
        'crónica urbana'              => [16],

        // Filosofía y ensayo (17)
        'filosofía'                   => [17],
        'ensayo'                      => [17],
        'ensayo filosófico'           => [17],
        'ensayo crítico'              => [17],
        'ensayo social'               => [17],
        'ensayo político'             => [17],
        'ensayo y filosofía'          => [17],
        'ensayo y crítica'            => [17],
        'ensayo y teología'           => [17],
        'estudios literarios'         => [17],
        'coloquios'                   => [17],
        'epistolario'                 => [17],

        // Autobiografía y memorias (18)
        'autobiografía'               => [18],
        'memorias'                    => [18],
        'diario'                      => [18],
        'autobiografía modernista'    => [18],
        'autobiografía novelada'      => [18, 1],
        'biografía novelada'          => [18, 1],
        'crónica personal'            => [18],
    ];

    public function up(): void
    {
        $json = file_get_contents(storage_path('app/clasificacion_2026-03-22_202337.json'));
        $libros = json_decode($json, true);

        $inserts = [];

        foreach ($libros as $libro) {
            if (! ($libro['apto'] ?? true)) continue;

            $libroId  = (int) $libro['id'];
            $corriente = strtolower(trim($libro['corriente'] ?? ''));
            $temaIds  = $this->mapa[$corriente] ?? [1]; // fallback: Ficción

            foreach ($temaIds as $temaId) {
                $inserts[] = ['libro_id' => $libroId, 'tema_id' => $temaId];
            }
        }

        // Deduplicar
        $unique = [];
        foreach ($inserts as $i) {
            $key = $i['libro_id'] . '-' . $i['tema_id'];
            $unique[$key] = $i;
        }

        foreach (array_chunk(array_values($unique), 500) as $chunk) {
            DB::table('libro_tema')->insertOrIgnore($chunk);
        }

        // $this->command is only available when run via artisan migrate --pretend or seeder context
        echo 'libro_tema insertados: ' . count($unique) . PHP_EOL;
    }

    public function down(): void
    {
        DB::table('libro_tema')->delete();
    }
};
