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
            if (!Schema::hasColumn('news', 'title_font_size')) {
                $table->unsignedTinyInteger('title_font_size')
                    ->default(News::DEFAULT_TITLE_FONT_SIZE)
                    ->after('excerpt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasColumn('news', 'title_font_size')) {
                $table->dropColumn('title_font_size');
            }
        });
    }
};
