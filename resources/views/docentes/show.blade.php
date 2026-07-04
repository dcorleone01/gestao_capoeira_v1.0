@extends('layouts.app')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Ficha do Docente: {{ $docente->nome }}</h1>
            <p>Membro do corpo técnico do Capoeirando!</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('docentes.imprimir', $docente->id) }}" target="_blank" class="btn" style="background-color: #059669; color: white;"><i class="fas fa-print"></i> Imprimir</a>
            <a href="{{ route('docentes.edit', $docente->id) }}" class="btn btn-primary"><i class="fas fa-edit"></i> Editar Dados</a>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-user-shield"></i> Dados de Identificação</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>Nome Completo</label><div class="form-control" style="background: #1e293b;">{{ $docente->nome }}</div></div>
            <div class="form-group col-3"><label>Apelido na Capoeira</label><div class="form-control" style="background: #1e293b; color: #fbbf24;">{{ $docente->apelido ?? 'Não Informado' }}</div></div>
            <div class="form-group col-3"><label>Data de Nascimento</label><div class="form-control" style="background: #1e293b;">{{ date('d/m/Y', strtotime($docente->nascimento)) }}</div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-address-book"></i> Contato & Comunicação</div>
        <div class="form-grid">
            <div class="form-group col-4"><label>Celular</label><div class="form-control" style="background: #1e293b;">{{ $docente->celular }}</div></div>
            <div class="form-group col-8"><label>E-mail</label><div class="form-control" style="background: #1e293b;">{{ $docente->email ?? 'Não cadastrado' }}</div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-graduation-cap"></i> Perfil Técnico & Atuação</div>
        <div class="form-grid">
            <div class="form-group col-4"><label>Graduação / Titulação</label><div class="form-control" style="background: #1e293b; font-weight: bold; color: #fde68a;">{{ $docente->graduacao }}</div></div>
            <div class="form-group col-4"><label>Unidade / Filial sob Responsabilidade</label><div class="form-control" style="background: #1e293b;">{{ $docente->unidade_responsavel }}</div></div>
            <div class="form-group col-4"><label>Tempo de Prática</label><div class="form-control" style="background: #1e293b;">{{ $docente->tempo_pratica ?? 'Não Informado' }}</div></div>
            <div class="form-group col-12"><label>Observações / Resumo Curricular</label><div class="form-control" style="background: #1e293b; min-height: 60px;">{{ $docente->observacoes ?? 'Nenhuma observação registrada.' }}</div></div>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('docentes.index') }}" class="btn btn-secondary">Voltar para Listagem</a>
    </div>
@endsection