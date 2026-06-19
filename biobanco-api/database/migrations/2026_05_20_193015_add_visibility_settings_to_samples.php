<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->json('public_visibility_settings')->nullable();
            if (!Schema::hasColumn('samples', 'species_class')) {
                $table->string('species_class')->nullable();
            }
            if (!Schema::hasColumn('samples', 'evaluation')) {
                $table->string('evaluation')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn(['public_visibility_settings', 'species_class', 'evaluation']);
        });
    }
};
