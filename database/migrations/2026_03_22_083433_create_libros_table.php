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
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('titulo_es')->nullable();
            $table->text('primer_parrafo');
            $table->text('primer_parrafo_es')->nullable();
            $table->smallInteger('anio_publicacion')->nullable();
            $table->string('portada_url')->nullable();
            $table->text('sinopsis')->nullable();
            $table->enum('fuente', ['standard_ebooks', 'gutenberg', 'contribucion'])->default('standard_ebooks');
            $table->string('fuente_id')->nullable()->unique()->comment('Identificador externo, ej: nombre del repo de GitHub');
            $table->foreignId('autor_id')->nullable()->constrained('autores')->nullOnDelete();
            $table->foreignId('movimiento_literario_id')->nullable()->constrained('movimientos_literarios')->nullOnDelete();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
