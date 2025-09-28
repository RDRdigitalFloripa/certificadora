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
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            
            // Dados Pessoais
            $table->string('nome');
            $table->string('cpf', 11)->unique();
            $table->string('rg', 20)->nullable();
            $table->date('data_nascimento');
            $table->enum('sexo', ['M', 'F', 'O'])->nullable();
            $table->enum('estado_civil', ['solteiro', 'casado', 'divorciado', 'viuvo', 'uniao_estavel'])->nullable();
            
            // Contato
            $table->string('email')->unique();
            $table->string('telefone', 15)->nullable();
            $table->string('celular', 15);
            
            // Endereço
            $table->string('cep', 8)->nullable();
            $table->string('endereco')->nullable();
            $table->string('numero', 10)->nullable();
            $table->string('complemento')->nullable();
            $table->string('bairro')->nullable();
            $table->string('cidade')->nullable();
            $table->string('estado', 2)->nullable();
            
            // Dados Acadêmicos
            $table->string('matricula')->unique();
            $table->enum('status', ['ativo', 'inativo', 'suspenso', 'formado', 'desistente'])->default('ativo');
            $table->date('data_matricula');
            $table->date('data_conclusao')->nullable();
            
            // Dados Profissionais (opcional)
            $table->string('profissao')->nullable();
            $table->string('empresa')->nullable();
            $table->string('cargo')->nullable();
            
            // Observações e Controle
            $table->text('observacoes')->nullable();
            $table->boolean('ativo')->default(true);
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            
            $table->timestamps();
            
            // Índices
            $table->index(['status', 'ativo']);
            $table->index('data_matricula');
            $table->index(['nome', 'cpf']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
