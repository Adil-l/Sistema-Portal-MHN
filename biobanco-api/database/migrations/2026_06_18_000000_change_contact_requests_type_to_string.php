<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * O tipo do pedido de contacto era um enum('agendamento','pedido'), demasiado
     * rígido: o formulário público enviava valores como "Pedido de Informação" e a
     * caixa de entrada filtrava por "amostra", causando truncamento (erro 500) no
     * MySQL/MariaDB. Passamos para string para aceitar os valores canónicos
     * (agendamento, pedido, amostra) e evitar futuros truncamentos.
     */
    public function up(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            $table->string('type', 50)->default('pedido')->change();
        });
    }

    public function down(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            $table->enum('type', ['agendamento', 'pedido'])->change();
        });
    }
};
