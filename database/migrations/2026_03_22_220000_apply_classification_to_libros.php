<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Mapeo nombre movimiento (JSON) → id en movimientos_literarios
    private array $movMap = [
        'Barroco'                    => 20,
        'Boom Latinoamericano'       => 32,
        'Ciencia ficción clásica'    => 13,
        'Clasicismo'                 => 1,
        'Clasicismo francés'         => 21,
        'Costumbrismo'               => 24,
        'Decadentismo'               => 29,
        'Épica antigua y clásica'    => 15,
        'Existencialismo'            => 11,
        'Generación del 27'          => 31,
        'Generación del 98'          => 27,
        'Generación Perdida'         => 9,
        'Ilustración'                => 2,
        'Literatura antigua y medieval' => 14,
        'Literatura gótica'          => 12,
        'Literatura medieval'        => 16,
        'Literatura victoriana'      => 10,
        'Modernismo'                 => 6,
        'Modernismo anglosajón'      => 30,
        'Modernismo hispanoamericano'=> 28,
        'Naturalismo'                => 5,
        'Nueva narrativa hispana'    => 34,
        'Parnasianismo y Simbolismo' => 26,
        'Picaresca'                  => 19,
        'Prerromanticismo'           => 22,
        'Realismo'                   => 4,
        'Realismo mágico'            => 33,
        'Realismo ruso'              => 25,
        'Renacimiento'               => 17,
        'Romanticismo'               => 3,
        'Romanticismo hispano'       => 23,
        'Siglo de Oro español'       => 18,
        'Simbolismo'                 => 7,
        'Vanguardias'                => 8,
    ];

    public function up(): void
    {
        $json   = file_get_contents(storage_path('app/clasificacion_2026-03-22_213513.json'));
        $libros = json_decode($json, true);

        $actualizados = 0;
        $descartados  = 0;
        $sinMovimiento = 0;

        foreach ($libros as $libro) {
            $id = (int) $libro['id'];

            // No aptos → desactivar
            if (! ($libro['apto'] ?? true)) {
                DB::table('libros')->where('id', $id)->update([
                    'activo'          => false,
                    'motivo_descarte' => mb_substr('IA: ' . ($libro['motivo_descarte'] ?? 'No literario'), 0, 255),
                ]);
                $descartados++;
                continue;
            }

            $movNombre  = $libro['movimiento_resuelto'] ?? null;
            $movId      = $movNombre ? ($this->movMap[$movNombre] ?? null) : null;
            $corriente  = isset($libro['corriente']) ? mb_substr($libro['corriente'], 0, 80) : null;
            $esCanon    = isset($libro['es_canon']) ? (bool) $libro['es_canon'] : null;

            if (! $movId) $sinMovimiento++;

            $update = [];
            if ($movId)               $update['movimiento_literario_id'] = $movId;
            if ($corriente !== null)   $update['corriente']               = $corriente;
            if ($esCanon !== null)     $update['es_canon']                = $esCanon;

            if (! empty($update)) {
                DB::table('libros')->where('id', $id)->update($update);
                $actualizados++;
            }
        }

        echo "Actualizados: {$actualizados} | Descartados: {$descartados} | Sin movimiento: {$sinMovimiento}" . PHP_EOL;
    }

    public function down(): void
    {
        // Revertir: limpiar campos de clasificación en todos los libros activos
        DB::table('libros')->update([
            'movimiento_literario_id' => null,
            'corriente'               => null,
            'es_canon'                => false,
        ]);
        DB::table('libros')->where('motivo_descarte', 'like', 'IA:%')->update([
            'activo'          => true,
            'motivo_descarte' => null,
        ]);
    }
};
