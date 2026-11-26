<?php

namespace Database\Seeders;

use App\Models\MovimientoLiterario;
use Illuminate\Database\Seeder;

class MovimientosLiterariosSeeder extends Seeder
{
    public function run(): void
    {
        $movimientos = [
            [
                'nombre'            => 'Clasicismo',
                'periodo'           => 'Siglos XVII-XVIII',
                'descripcion'       => 'Movimiento que tomó como modelo la antigüedad grecolatina, valorando el orden, la razón y la armonía formal.',
                'contexto_historico'=> 'Surgió en Europa durante el Absolutismo monárquico y la Ilustración temprana.',
            ],
            [
                'nombre'            => 'Ilustración',
                'periodo'           => 'Siglo XVIII',
                'descripcion'       => 'Corriente filosófica y literaria que exaltó la razón como guía del pensamiento humano y cuestionó las tradiciones.',
                'contexto_historico'=> 'Contexto de la Revolución Francesa y la Independencia americana.',
            ],
            [
                'nombre'            => 'Romanticismo',
                'periodo'           => '1800-1850',
                'descripcion'       => 'Reacción contra el racionalismo ilustrado. Exaltó el sentimiento, la imaginación, la naturaleza y el individuo.',
                'contexto_historico'=> 'Surgió tras las revoluciones americana y francesa, en un contexto de nacionalismos emergentes.',
            ],
            [
                'nombre'            => 'Realismo',
                'periodo'           => '1850-1890',
                'descripcion'       => 'Representación fiel y objetiva de la realidad cotidiana, con especial atención a las clases sociales y la vida ordinaria.',
                'contexto_historico'=> 'Aparece con la industrialización y el ascenso de la burguesía en Europa.',
            ],
            [
                'nombre'            => 'Naturalismo',
                'periodo'           => '1870-1900',
                'descripcion'       => 'Extensión del realismo que aplicó el método científico a la literatura, mostrando la influencia del entorno y la herencia en el ser humano.',
                'contexto_historico'=> 'Influenciado por el darwinismo y el positivismo científico.',
            ],
            [
                'nombre'            => 'Modernismo',
                'periodo'           => '1890-1930',
                'descripcion'       => 'Búsqueda de nuevas formas expresivas, ruptura con la tradición, experimentación con el lenguaje y la conciencia subjetiva.',
                'contexto_historico'=> 'Reacción ante la industrialización y el materialismo de la época victoriana.',
            ],
            [
                'nombre'            => 'Simbolismo',
                'periodo'           => '1880-1910',
                'descripcion'       => 'Movimiento poético que usó símbolos y metáforas para expresar estados de ánimo y realidades espirituales más allá de lo visible.',
                'contexto_historico'=> 'Surgió en Francia como reacción al realismo y al positivismo.',
            ],
            [
                'nombre'            => 'Vanguardias',
                'periodo'           => '1910-1940',
                'descripcion'       => 'Conjunto de movimientos experimentales (Dadaísmo, Surrealismo, Futurismo, Expresionismo) que rompieron radicalmente con las formas literarias tradicionales.',
                'contexto_historico'=> 'Contexto de la Primera y Segunda Guerra Mundial y la crisis de la modernidad.',
            ],
            [
                'nombre'            => 'Generación Perdida',
                'periodo'           => '1920-1940',
                'descripcion'       => 'Grupo de escritores anglosajones que vivieron la Primera Guerra Mundial y reflejaron el desencanto, el nihilismo y la búsqueda de identidad.',
                'contexto_historico'=> 'Posguerra de la Primera Guerra Mundial, principalmente en París y Nueva York.',
            ],
            [
                'nombre'            => 'Literatura victoriana',
                'periodo'           => '1837-1901',
                'descripcion'       => 'Literatura producida durante el reinado de la reina Victoria en Reino Unido, caracterizada por la crítica social, el moralismo y el realismo.',
                'contexto_historico'=> 'Revolución industrial, expansión del Imperio Británico y auge de la clase media.',
            ],
            [
                'nombre'            => 'Existencialismo',
                'periodo'           => '1940-1960',
                'descripcion'       => 'Corriente filosófica y literaria que exploró la existencia humana, la libertad, la angustia y la búsqueda de sentido.',
                'contexto_historico'=> 'Surgió tras la Segunda Guerra Mundial en Europa, especialmente en Francia.',
            ],
            [
                'nombre'            => 'Literatura gótica',
                'periodo'           => '1760-1900',
                'descripcion'       => 'Género que combinó terror, misterio, lo sobrenatural y la oscuridad psicológica en ambientes lúgubres.',
                'contexto_historico'=> 'Surgió en Inglaterra como reacción al racionalismo ilustrado.',
            ],
            [
                'nombre'            => 'Ciencia ficción clásica',
                'periodo'           => '1818-1950',
                'descripcion'       => 'Narrativa especulativa que exploró los efectos de la ciencia y la tecnología en la sociedad y el ser humano.',
                'contexto_historico'=> 'Paralelo al desarrollo científico e industrial de los siglos XIX y XX.',
            ],
            [
                'nombre'            => 'Literatura antigua y medieval',
                'periodo'           => 'Hasta siglo XV',
                'descripcion'       => 'Obras de la antigüedad grecolatina, épica medieval, textos filosóficos y religiosos fundacionales de la literatura occidental.',
                'contexto_historico'=> 'Desde Grecia y Roma clásicas hasta el final de la Edad Media europea.',
            ],
        ];

        foreach ($movimientos as $datos) {
            MovimientoLiterario::firstOrCreate(
                ['nombre' => $datos['nombre']],
                $datos
            );
        }

        $this->command->info('Movimientos literarios insertados: ' . count($movimientos));
    }
}
