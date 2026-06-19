<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('return_notes');
            $table->string('file_name')->nullable()->after('file_path');
            $table->string('file_mime')->nullable()->after('file_name');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('contact_phone');
            $table->string('file_name')->nullable()->after('file_path');
            $table->string('file_mime')->nullable()->after('file_name');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_name', 'file_mime']);
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_name', 'file_mime']);
        });
    }
};