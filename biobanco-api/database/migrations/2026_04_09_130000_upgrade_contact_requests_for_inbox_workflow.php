<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            $table->string('status', 24)->default('new')->after('is_read');
            $table->timestamp('answered_at')->nullable()->after('status');
            $table->foreignId('answered_by')->nullable()->after('answered_at')->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable()->after('answered_by');
            $table->foreignId('archived_by')->nullable()->after('archived_at')->constrained('users')->nullOnDelete();
            $table->string('source', 60)->nullable()->after('archived_by');

            $table->index(['type', 'status']);
            $table->index('archived_at');
        });

        Schema::create('contact_request_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_request_id')->constrained('contact_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject');
            $table->text('message');
            $table->string('sent_to');
            $table->string('delivery_status', 24)->default('pending');
            $table->timestamp('mailed_at')->nullable();
            $table->timestamps();

            $table->index(['contact_request_id', 'created_at']);
        });

        DB::table('contact_requests')->update([
            'status' => DB::raw("CASE WHEN is_read = 1 THEN 'read' ELSE 'new' END"),
            'source' => 'website_public',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_request_replies');

        Schema::table('contact_requests', function (Blueprint $table) {
            $table->dropIndex(['type', 'status']);
            $table->dropIndex(['archived_at']);
            $table->dropConstrainedForeignId('answered_by');
            $table->dropConstrainedForeignId('archived_by');
            $table->dropColumn([
                'status',
                'answered_at',
                'archived_at',
                'source',
            ]);
        });
    }
};
