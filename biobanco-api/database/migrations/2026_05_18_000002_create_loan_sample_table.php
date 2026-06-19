<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_sample', function (Blueprint $table) {
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sample_id')->constrained()->restrictOnDelete();
            $table->primary(['loan_id', 'sample_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_sample');
    }
};