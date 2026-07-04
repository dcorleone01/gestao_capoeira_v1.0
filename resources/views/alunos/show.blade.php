@extends('layouts.app')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Ficha do Aluno: {{ $aluno->nome }}</h1>
            <p>Cadastrado por {{ $aluno->docente_nome }} em {{ $aluno->created_at->format('d/m/Y') }}</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('alunos.imprimir', $aluno->id) }}" target="_blank" class="btn" style="background-color: #059669; color: white;"><i class="fas fa-print"></i> Imprimir</a>
            <a href="{{ route('alunos.edit', $aluno->id) }}" class="btn btn-primary"><i class="fas fa-edit"></i> Editar Dados</a>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-id-card"></i> Dados de Identificação</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>Nome Completo</label><div class="form-control" style="background: #1e293b;">{{ $aluno->nome }}</div></div>
            <div class="form-group col-3"><label>Apelido</label><div class="form-control" style="background: #1e293b; color: #fbbf24;">{{ $aluno->apelido ?? 'Não Informado' }}</div></div>
            <div class="form-group col-3"><label>Data de Nascimento</label><div class="form-control" style="background: #1e293b;">{{ date('d/m/Y', strtotime($aluno->nascimento)) }}</div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-map-marker-alt"></i> Contato e Família</div>
        <div class="form-grid">
            <div class="form-group col-4"><label>Celular</label><div class="form-control" style="background: #1e293b;">{{ $aluno->celular }}</div></div>
            <div class="form-group col-8"><label>E-mail</label><div class="form-control" style="background: #1e293b;">{{ $aluno->email ?? 'Não cadastrado' }}</div></div>
            <div class="form-group col-6"><label>Nome da Mãe</label><div class="form-control" style="background: #1e293b;">{{ $aluno->mae }}</div></div>
            <div class="form-group col-6"><label>Nome do Pai</label><div class="form-control" style="background: #1e293b;">{{ $aluno->pai ?? 'Não Informado' }}</div></div>
            <div class="form-group col-8"><label>Endereço</label><div class="form-control" style="background: #1e293b;">{{ $aluno->endereco }}</div></div>
            <div class="form-group col-4"><label>Cidade</label><div class="form-control" style="background: #1e293b;">{{ $aluno->cidade }}</div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-award"></i> Histórico Técnico & Saúde</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>Graduação Atual (Corda)</label><div class="form-control" style="background: #1e293b; font-weight: bold; color: #60a5fa;">{{ $aluno->graduacao }}</div></div>
            <div class="form-group col-6"><label>Local de Treino / Filial</label><div class="form-control" style="background: #1e293b;">{{ $aluno->local }}</div></div>
            <div class="form-group col-12"><label>Restrições de Saúde / Alergias</label><div class="form-control" style="background: #1e293b; min-height: 60px;">{{ $aluno->saude ?? 'Nenhuma restrição médica informada.' }}</div></div>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">Voltar para Listagem</a>
    </div>
@endsection