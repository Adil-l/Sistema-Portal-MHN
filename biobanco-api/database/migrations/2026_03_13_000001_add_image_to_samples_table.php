<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adiciona a coluna `image` à tabela samples.
 * Executar: php artisan migrate
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            // Caminho relativo ao disco 'public' (storage/app/public/samples/...)
            $table->string('image')->nullable()->after('is_published');
        });
    }

    public function down(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};