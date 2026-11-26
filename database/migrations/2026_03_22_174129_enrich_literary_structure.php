<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── movimientos_literarios ──────────────────────────────────────────
        Schema::table('movimientos_literarios', function (Blueprint $table) {
            $table->unsignedSmallInteger('periodo_inicio')->nullable()->after('periodo');
            $table->unsignedSmallInteger('periodo_fin')->nullable()->after('periodo_inicio');
            $table->string('ambito', 60)->nullable()->after('periodo_fin')
                  ->comment('hispanico|anglosaxon|frances|ruso|aleman|universal');
            $table->json('obras_clave')->nullable()->after('contexto_historico');
            $table->json('autores_clave')->nullable()->after('obras_clave');
        });

        // ── libros ──────────────────────────────────────────────────────────
        Schema::table('libros', function (Blueprint $table) {
            $table->tinyInteger('dificultad')->unsigned()->nullable()->after('activo')
                  ->comment('1-5, estimado por IA segun vocabulario y epoca');
            $table->boolean('es_canon')->default(false)->after('dificultad')
                  ->comment('Obra considerada canonica en su movimiento');
            $table->string('corriente', 120)->nullable()->after('movimiento_literario_id')
                  ->comment('Sub-movimiento especifico: Romanticismo gotico, Realismo ruso...');
        });

        // ── canon ───────────────────────────────────────────────────────────
        Schema::create('canonos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('slug')->unique();
            $table->text('descripcion')->nullable();
            $table->string('ambito', 60)->nullable()
                  ->comment('hispanico|anglosaxon|bachillerato|universal');
            $table->boolean('publico')->default(true);
            $table->timestamps();
        });

        Schema::create('canon_libro', function (Blueprint $table) {
            $table->foreignId('canon_id')->constrained('canonos')->cascadeOnDelete();
            $table->foreignId('libro_id')->constrained('libros')->cascadeOnDelete();
            $table->unsignedSmallInteger('orden')->default(0);
            $table->primary(['canon_id', 'libro_id']);
        });

        // ── preguntas_reflexion ─────────────────────────────────────────────
        Schema::create('preguntas_reflexion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('libro_id')->constrained('libros')->cascadeOnDelete();
            $table->text('pregunta');
            $table->string('nivel', 20)->default('bachillerato')
                  ->comment('primaria|secundaria|bachillerato|universidad');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preguntas_reflexion');
        Schema::dropIfExists('canon_libro');
        Schema::dropIfExists('canonos');

        Schema::table('libros', function (Blueprint $table) {
            $table->dropColumn(['dificultad', 'es_canon', 'corriente']);
        });

        Schema::table('movimientos_literarios', function (Blueprint $table) {
            $table->dropColumn(['periodo_inicio', 'periodo_fin', 'ambito', 'obras_clave', 'autores_clave']);
        });
    }
};
