<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('temas', function (Blueprint $table) {
            $table->enum('categoria', [
                'ficcion', 'misterio', 'aventura', 'romance',
                'ciencia_ficcion', 'terror', 'historico', 'humor',
                'poesia', 'infantil', 'filosofia', 'biografia',
                'drama', 'no_ficcion',
            ])->nullable()->after('nombre_es')->index();
        });
    }

    public function down(): void
    {
        Schema::table('temas', function (Blueprint $table) {
            $table->dropColumn('categoria');
        });
    }
};
