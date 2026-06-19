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
        Schema::create('processings', function (Blueprint $table) {
            $table->id();
            // Relaciona com a amostra original
            $table->foreignId('sample_id')->constrained('samples')->onDelete('cascade');

            // Dados do Formulário (conforme seu print)
            $table->string('extraction_type'); // Ex: DNA Genómico
            $table->string('protocol');        // Ex: Kit Comercial
            $table->decimal('volume', 8, 2);   // Volume (µL)
            $table->decimal('concentration', 8, 2); // Conc. (ng/µL)
            $table->decimal('ratio_260_280', 4, 2);  // Ratio 260/280 (Pureza)

            $table->text('lab_notes')->nullable(); // Notas de Lab

            // Responsável e Auditoria
            $table->foreignId('user_id')->constrained('users'); // Técnico responsável
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processings');
    }
};
