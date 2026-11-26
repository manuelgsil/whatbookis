<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('canon_libro', function (Blueprint $table) {
            $table->dropForeign(['canon_id']);
        });

        Schema::rename('canonos', 'canon');

        Schema::table('canon_libro', function (Blueprint $table) {
            $table->foreign('canon_id')->references('id')->on('canon')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('canon_libro', function (Blueprint $table) {
            $table->dropForeign(['canon_id']);
        });

        Schema::rename('canon', 'canonos');

        Schema::table('canon_libro', function (Blueprint $table) {
            $table->foreign('canon_id')->references('id')->on('canonos')->cascadeOnDelete();
        });
    }
};
