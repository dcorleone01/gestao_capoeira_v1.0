@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Editar Registro do Diário</h1>
        <p>Modifique as informações ou notas pedagógicas da aula ministrada no sistema CAPOEIRANDO.</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('diarios.update', $diario->id) }}" method="POST">
        @csrf 
        @method('PUT')

        <div class="form-section">
            <div class="section-title"><i class="fas fa-feather-alt"></i> Alterar Dados da Aula</div>
            <div class="form-grid">
                <!-- Linha 1: Data (3) + Turma (6) + Alunos (3) = 12 -->
                <div class="form-group col-3">
                    <label>Data da Aula *</label>
                    <input type="date" name="data_aula" class="form-control" value="{{ $diario->data_aula }}" required>
                </div>
                <div class="form-group col-6">
                    <label>Turma / Unidade *</label>
                    <input type="text" name="turma_unidade" class="form-control" value="{{ $diario->turma_unidade }}" required>
                </div>
                <div class="form-group col-3">
                    <label>Total de Alunos Presentes *</label>
                    <input type="number" name="total_alunos" class="form-control" min="0" value="{{ $diario->total_alunos }}" required>
                </div>

                <!-- Linha 2: Recuperação do Docente cadastrado (12) -->
                <div class="form-group col-12" style="margin-top: 10px;">
                    <label>Docente / Instrutor Responsável *</label>
                    <input type="text" name="docente_nome" class="form-control" value="{{ $diario->docente_nome ?? '' }}" required>
                </div>

                <!-- Linha 3: Conteúdo Programático (12) -->
                <div class="form-group col-12" style="margin-top: 10px;">
                    <label>Conteúdo Programático Principal *</label>
                    <input type="text" name="conteudo" class="form-control" value="{{ $diario->conteudo }}" required>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-comment-alt"></i> Observações Pedagógicas</div>
            <div class="form-grid">
                <div class="form-group col-12">
                    <label>Evolução da turma, notas sobre graduações ou ocorrências/lesões</label>
                    <textarea name="observacoes" class="form-control" rows="4">{{ $diario->observacoes }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('diarios.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Atualizar Diário</button>
        </div>
    </form>
@endsection