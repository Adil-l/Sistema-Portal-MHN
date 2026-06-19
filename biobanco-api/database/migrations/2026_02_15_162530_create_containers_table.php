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
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            // A qual geleira este container pertence
            $table->foreignId('freezer_id')->constrained('freezers')->onDelete('cascade');

            // Auto-relacionamento: Um container pode estar dentro de outro (ex: Gaveta dentro de Cacifo)
            $table->unsignedBigInteger('parent_id')->nullable();

            $table->string('name'); // Ex: "Cacifo A", "Gaveta 2", "Caixa Vermelha", "Slot 12"
            $table->string('category'); // Para distinguir se é 'cacifo', 'gaveta', 'caixa', etc.

            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('containers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('containers');
    }
};
