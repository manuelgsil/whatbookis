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
        Schema::table('movimientos_literarios', function (Blueprint $table) {
            $table->smallInteger('periodo_inicio')->nullable()->change();
            $table->smallInteger('periodo_fin')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_literarios', function (Blueprint $table) {
            $table->unsignedSmallInteger('periodo_inicio')->nullable()->change();
            $table->unsignedSmallInteger('periodo_fin')->nullable()->change();
        });
    }
};
