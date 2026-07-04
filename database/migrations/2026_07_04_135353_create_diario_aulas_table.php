<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diario_aulas', function (Blueprint $table) {
            $table->id();
            
            // Vincula ao usuário/docente que está lançando o diário
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Dados da Aula
            $table->date('data_aula');
            $table->string('turma_unidade'); // Ex: Matriz - Infantil / Filial Centro - Adulto
            $table->string('conteudo'); // Conteúdo principal (Ex: Treino de rasteira, sequência de São Bento)
            $table->integer('total_alunos')->default(0); // Qtd de alunos presentes
            $table->text('observacoes')->nullable(); // Ocorrências, lesões ou notas de evolução
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diario_aulas');
    }
};