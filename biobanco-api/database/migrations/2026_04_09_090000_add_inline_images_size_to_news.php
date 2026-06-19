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
            if (!Schema::hasColumn('news', 'inline_images_size')) {
                $table->string('inline_images_size', 16)
                    ->default(News::DEFAULT_INLINE_IMAGE_SIZE)
                    ->after('inline_images_order');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasColumn('news', 'inline_images_size')) {
                $table->dropColumn('inline_images_size');
            }
        });
    }
};
