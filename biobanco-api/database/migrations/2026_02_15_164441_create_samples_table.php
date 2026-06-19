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
        Schema::create('samples', function (Blueprint $table) {
            $table->id();
            // Identificação (Ficha)
            $table->string('field_code')->unique();       // Código de campo
            $table->string('lab_code')->unique(); // Cód. Do Lab.

            // Tipo de Amostra (Checkboxes na ficha)
            $table->enum('sample_type', ['Sangue', 'Tecido', 'Fezes', 'Pelo', 'Ecto', 'Outro']);

            // Dados Biológicos
            $table->string('species');          // Espécie
            $table->string('sex')->nullable();  // Sexo
            $table->string('age')->nullable();  // Idade
            $table->string('origin');           // Origem

            // Proveniência e Recolha
            $table->string('provider');         // Entregador/Proveniência
            $table->date('collected_at');       // Data (da ficha)

            // Localização (Onde está guardada)
            // Relaciona com a tabela de containers (o Slot final)
            $table->foreignId('container_id')->nullable()->constrained('containers');

            // Status e Auditoria
            $table->enum('status', ['processada', 'nao_processada', 'emprestada', 'descartada'])->default('nao_processada');
            $table->foreignId('user_id')->constrained('users'); // Quem registou (Assinatura)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('samples');
    }
};
