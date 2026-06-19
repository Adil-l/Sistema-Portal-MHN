<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('freezers', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Nome da Geleira (ex: Ultra-Freezer 01)
            $table->string('code')->unique();   // Código interno/Património
            $table->decimal('temperature', 5, 2); // Temperatura atual/alvo
            $table->enum('type', ['processada', 'nao_processada']); // Tipo principal
            $table->string('location');         // Sala/Laboratório
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('freezers');
    }
};
