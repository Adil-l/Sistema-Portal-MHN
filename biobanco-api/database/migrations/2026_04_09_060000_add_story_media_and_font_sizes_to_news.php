<?php

use App\Models\News;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'inline_image_primary')) {
                $table->string('inline_image_primary')->nullable()->after('image');
            }

            if (!Schema::hasColumn('news', 'inline_image_secondary')) {
                $table->string('inline_image_secondary')->nullable()->after('inline_image_primary');
            }

            if (!Schema::hasColumn('news', 'summary_font_size')) {
                $table->unsignedTinyInteger('summary_font_size')
                    ->default(News::DEFAULT_SUMMARY_FONT_SIZE)
                    ->after('excerpt');
            }

            if (!Schema::hasColumn('news', 'body_font_size')) {
                $table->unsignedTinyInteger('body_font_size')
                    ->default(News::DEFAULT_BODY_FONT_SIZE)
                    ->after('summary_font_size');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $columns = [];

            foreach (['inline_image_primary', 'inline_image_secondary', 'summary_font_size', 'body_font_size'] as $column) {
                if (Schema::hasColumn('news', $column)) {
                    $columns[] = $column;
                }
            }

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
