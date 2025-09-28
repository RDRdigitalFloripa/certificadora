<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            
            // Dados da empresa
            $table->string('cnpj', 18)->unique(); // 00.000.000/0000-00
            $table->string('razao_social');
            $table->string('nome_fantasia')->nullable();
            $table->string('inscricao_estadual')->nullable();
            $table->string('inscricao_municipal')->nullable();
            
            // Dados de contato
            $table->string('email')->unique();
            $table->string('telefone', 15)->nullable(); // (00) 00000-0000
            $table->string('celular', 15)->nullable(); // (00) 00000-0000
            $table->string('site')->nullable();
            
            // Endereço
            $table->string('cep', 9); // 00000-000
            $table->string('logradouro');
            $table->string('numero');
            $table->string('complemento')->nullable();
            $table->string('bairro');
            $table->string('cidade');
            $table->string('estado', 2);
            
            // Dados do responsável
            $table->string('responsavel_nome');
            $table->string('responsavel_cpf', 14); // 000.000.000-00
            $table->string('responsavel_email');
            $table->string('responsavel_telefone', 15); // (00) 00000-0000
            $table->string('responsavel_cargo')->nullable();
            
            // Status e observações
            $table->enum('status', ['ativo', 'inativo', 'pendente'])->default('ativo');
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
