<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'inline_images_order')) {
                $table->string('inline_images_order', 120)
                    ->nullable()
                    ->after('inline_image_secondary');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasColumn('news', 'inline_images_order')) {
                $table->dropColumn('inline_images_order');
            }
        });
    }
};
