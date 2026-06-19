<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'inline_image_primary_insert_after')) {
                $table->unsignedSmallInteger('inline_image_primary_insert_after')->nullable()->after('inline_image_primary_caption');
            }

            if (!Schema::hasColumn('news', 'inline_image_secondary_insert_after')) {
                $table->unsignedSmallInteger('inline_image_secondary_insert_after')->nullable()->after('inline_image_secondary_caption');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('news', 'inline_image_primary_insert_after') ? 'inline_image_primary_insert_after' : null,
                Schema::hasColumn('news', 'inline_image_secondary_insert_after') ? 'inline_image_secondary_insert_after' : null,
            ]));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
