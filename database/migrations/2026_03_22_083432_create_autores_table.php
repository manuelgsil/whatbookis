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
        Schema::create('autores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->smallInteger('nacimiento')->nullable();
            $table->smallInteger('fallecimiento')->nullable();
            $table->string('nacionalidad')->nullable();
            $table->text('biografia_corta')->nullable();
            $table->foreignId('movimiento_literario_id')->nullable()->constrained('movimientos_literarios')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autores');
    }
};
