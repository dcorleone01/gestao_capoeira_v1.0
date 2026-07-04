<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docentes', function (Blueprint $table) {
            $table->id();
            
            // Relacionamento opcional com a tabela de usuários (caso ele tenha login)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Dados Cadastrais
            $table->string('nome');
            $table->string('apelido')->nullable();
            $table->date('nascimento');
            $table->string('celular');
            $table->string('email')->nullable();
            
            // Dados Técnicos de Capoeira
            $table->string('graduacao'); // Mestre, Contramestre, Professor, Instrutor
            $table->string('tempo_pratica')->nullable(); // Ex: 15 anos
            $table->string('unidade_responsavel')->nullable(); // Filial que ele gerencia
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('docentes');
    }
};