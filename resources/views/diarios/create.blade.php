@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Novo Registro de Diário</h1>
        <p>Insira o resumo do conteúdo trabalhado na roda ou treino hoje no sistema CAPOEIRANDO.</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('diarios.store') }}" method="POST">
        @csrf 

        <div class="form-section">
            <div class="section-title"><i class="fas fa-feather-alt"></i> Dados da Aula</div>
            <div class="form-grid">
                <!-- Linha 1: Data (3) + Turma (6) + Alunos (3) = 12 -->
                <div class="form-group col-3">
                    <label>Data da Aula *</label>
                    <input type="date" name="data_aula" class="form-control" value="{{ old('data_aula', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group col-6">
                    <label>Turma / Unidade *</label>
                    <input type="text" name="turma_unidade" class="form-control" placeholder="Ex: Matriz - Adulto Avançado" value="{{ old('turma_unidade') }}" required>
                </div>
                <div class="form-group col-3">
                    <label>Total de Alunos Presentes *</label>
                    <input type="number" name="total_alunos" class="form-control" min="0" placeholder="0" value="{{ old('total_alunos') }}" required>
                </div>

                <!-- Linha 2: Docente Responsável pela aula (12) -->
                <div class="form-group col-12" style="margin-top: 10px;">
                    <label>Docente / Instrutor Responsável *</label>
                    <input type="text" name="docente_nome" class="form-control" placeholder="Ex: Professor Sombra" value="{{ old('docente_nome') }}" required>
                </div>

                <!-- Linha 3: Conteúdo Programático (12) -->
                <div class="form-group col-12" style="margin-top: 10px;">
                    <label>Conteúdo Programático Principal *</label>
                    <input type="text" name="conteudo" class="form-control" placeholder="Ex: Sequências de queixada, esquivas e aplicação de rasteira" value="{{ old('conteudo') }}" required>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-comment-alt"></i> Observações Pedagógicas (Opcional)</div>
            <div class="form-grid">
                <div class="form-group col-12">
                    <label>Evolução da turma, notas sobre graduações ou ocorrências/lesões</label>
                    <textarea name="observacoes" class="form-control" rows="4" placeholder="Escreva observações relevantes sobre o rendimento dos alunos no treino...">{{ old('observacoes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('diarios.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar no Diário</button>
        </div>
    </form>
@endsection