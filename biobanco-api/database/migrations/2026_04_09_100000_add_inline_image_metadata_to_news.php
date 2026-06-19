<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'inline_image_primary_alt')) {
                $table->string('inline_image_primary_alt', 180)->nullable()->after('inline_image_primary');
            }

            if (!Schema::hasColumn('news', 'inline_image_primary_caption')) {
                $table->string('inline_image_primary_caption', 220)->nullable()->after('inline_image_primary_alt');
            }

            if (!Schema::hasColumn('news', 'inline_image_secondary_alt')) {
                $table->string('inline_image_secondary_alt', 180)->nullable()->after('inline_image_secondary');
            }

            if (!Schema::hasColumn('news', 'inline_image_secondary_caption')) {
                $table->string('inline_image_secondary_caption', 220)->nullable()->after('inline_image_secondary_alt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('news', 'inline_image_primary_alt') ? 'inline_image_primary_alt' : null,
                Schema::hasColumn('news', 'inline_image_primary_caption') ? 'inline_image_primary_caption' : null,
                Schema::hasColumn('news', 'inline_image_secondary_alt') ? 'inline_image_secondary_alt' : null,
                Schema::hasColumn('news', 'inline_image_secondary_caption') ? 'inline_image_secondary_caption' : null,
            ]));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
