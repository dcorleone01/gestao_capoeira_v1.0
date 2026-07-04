<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Este método 'up' roda quando criamos a tabela no banco.
     */
    /**
     * Este método 'up' roda quando criamos a tabela no banco.
     */
    public function up(): void
    {
        Schema::create('alunos', function (Blueprint $table) {
            // Cria uma coluna 'id' automática e auto-incrementada
            $table->id();
            
            // 1. Identificação Individual
            $table->string('nome');
            $table->string('apelido')->nullable(); 
            $table->date('nascimento');           
            
            // 2. Contato e Endereço
            $table->string('celular');
            $table->string('email')->nullable();
            $table->string('mae');
            $table->string('pai')->nullable();
            $table->string('endereco');
            $table->string('cidade');
            
            // 3. Dados Técnicos e Vínculo de Segurança
            $table->string('graduacao');
            $table->string('local');
            
            // CHAVE ESTRANGEIRA: Vincula o aluno diretamente ao ID do usuário/docente logado que o cadastrou
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Se você ainda quiser guardar o nome do docente em texto por fora, pode manter esta linha:
            $table->string('docente_nome')->nullable(); 
            
            // 4. Saúde e Cuidados
            $table->text('saude')->nullable();   
            
            // Cria as colunas 'created_at' e 'updated_at'
            $table->timestamps();
        });
    }

    /**
     * Este método 'down' serve para deletar a tabela caso dê algo errado.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};