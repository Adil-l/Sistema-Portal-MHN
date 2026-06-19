<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('subtitle')->nullable()->after('title');
            $table->text('excerpt')->nullable()->after('content');
            $table->string('status')->default('draft')->after('excerpt');
            $table->timestamp('published_at')->nullable()->after('status');
            $table->index('status');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->text('excerpt')->nullable()->after('description');
            $table->string('status')->default('draft')->after('excerpt');
            $table->timestamp('published_at')->nullable()->after('status');
            $table->index('status');
        });

        DB::table('news')->orderBy('id')->get()->each(function ($item) {
            $content = (string) ($item->content ?? '');
            $excerpt = Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($content))), 180, '…');
            $status = ($item->is_published ?? false) ? 'published' : 'draft';

            DB::table('news')
                ->where('id', $item->id)
                ->update([
                    'excerpt' => $excerpt,
                    'status' => $status,
                    'published_at' => ($item->is_published ?? false)
                        ? ($item->created_at ?? now())
                        : null,
                ]);
        });

        DB::table('articles')->orderBy('id')->get()->each(function ($item) {
            $description = (string) ($item->description ?? '');
            $excerpt = Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($description))), 220, '…');
            $status = ($item->is_public ?? false) ? 'public' : 'draft';

            DB::table('articles')
                ->where('id', $item->id)
                ->update([
                    'excerpt' => $excerpt,
                    'status' => $status,
                    'published_at' => ($item->is_public ?? false)
                        ? ($item->created_at ?? now())
                        : null,
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['subtitle', 'excerpt', 'status', 'published_at']);
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['excerpt', 'status', 'published_at']);
        });
    }
};
