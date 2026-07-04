@extends('layouts.app')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Detalhes da Aula</h1>
            <p>Registro pedagógico efetuado por {{ $diario->user->name }}.</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('diarios.imprimir', $diario->id) }}" target="_blank" class="btn" style="background-color: #059669; color: white;"><i class="fas fa-print"></i> Imprimir</a>
            <a href="{{ route('diarios.edit', $diario->id) }}" class="btn btn-primary"><i class="fas fa-edit"></i> Editar Registro</a>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-info-circle"></i> Resumo Técnico da Aula</div>
        <div class="form-grid">
            <div class="form-group col-4"><label>Data da Aula</label><div class="form-control" style="background: #1e293b;">{{ date('d/m/Y', strtotime($diario->data_aula)) }}</div></div>
            <div class="form-group col-5"><label>Turma / Unidade</label><div class="form-control" style="background: #1e293b; color: #fbbf24;">{{ $diario->turma_unidade }}</div></div>
            <div class="form-group col-3"><label>Total de Alunos Presentes</label><div class="form-control" style="background: #1e293b;">{{ $diario->total_alunos }}</div></div>
            <div class="form-group col-12"><label>Conteúdo Ministrado</label><div class="form-control" style="background: #1e293b; height: auto; min-height: 44px;">{{ $diario->conteudo }}</div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-comment-alt"></i> Observações da Roda / Evolução</div>
        <div style="background: #1e293b; border-radius: 6px; padding: 16px; border: 1px solid var(--border-color); color: var(--text-muted); font-size: 14px; min-height: 80px; line-height: 1.5;">
            {!! nl2br(e($diario->observacoes)) ?? '<em>Nenhuma observação lançada para este treino.</em>' !!}
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('diarios.index') }}" class="btn btn-secondary">Voltar para Diários</a>
    </div>
@endsection