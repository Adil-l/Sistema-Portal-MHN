<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('borrowed_to');
            $table->date('loan_date');
            $table->date('due_date');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('has_publication')->default(false);
            $table->date('returned_at')->nullable();
            $table->text('return_notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};