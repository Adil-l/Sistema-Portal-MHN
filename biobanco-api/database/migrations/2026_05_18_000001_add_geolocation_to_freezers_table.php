<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adiciona coordenadas geográficas (latitude e longitude) à tabela de geleiras.
     */
    public function up(): void
    {
        Schema::table('freezers', function (Blueprint $table) {
            $table->decimal('latitude',  10, 7)->nullable()->after('description')
                  ->comment('Latitude geográfica da geleira (WGS 84)');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude')
                  ->comment('Longitude geográfica da geleira (WGS 84)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('freezers', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};