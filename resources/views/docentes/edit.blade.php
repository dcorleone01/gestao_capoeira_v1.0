@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Editar Docente: {{ $docente->nome }}</h1>
        <p>Atualize as informações cadastrais ou técnicas abaixo no sistema CAPOEIRANDO.</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('docentes.update', $docente->id) }}" method="POST">
        @csrf 
        @method('PUT')

        <div class="form-section">
            <div class="section-title"><i class="fas fa-user-tie"></i> 1. Informações Pessoais</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Nome Completo *</label><input type="text" name="nome" class="form-control" value="{{ $docente->nome }}" required></div>
                <div class="form-group col-3"><label>Apelido na Capoeira</label><input type="text" name="apelido" class="form-control" value="{{ $docente->apelido }}"></div>
                <div class="form-group col-3"><label>Data de Nascimento *</label><input type="date" name="nascimento" class="form-control" value="{{ $docente->nascimento }}" required></div>
                
                <div class="form-group col-4"><label>CPF *</label><input type="text" name="cpf" class="form-control" value="{{ $docente->cpf }}" required></div>
                <div class="form-group col-4"><label>RG</label><input type="text" name="rg" class="form-control" value="{{ $docente->rg }}"></div>
                <div class="form-group col-4"><label>Celular de Contato *</label><input type="text" name="celular" class="form-control" value="{{ $docente->celular }}" required></div>
                
                <div class="form-group col-12"><label>E-mail *</label><input type="email" name="email" class="form-control" value="{{ $docente->email }}" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-graduation-cap"></i> 2. Histórico, Titulação e Situação</div>
            <div class="form-grid">
                <div class="form-group col-3">
                    <label>Titulação / Graduação Atual *</label>
                    <select name="graduacao" class="form-control" required>
                        <option value="Mestre" {{ $docente->graduacao == 'Mestre' ? 'selected' : '' }}>Mestre</option>
                        <option value="Contramestre" {{ $docente->graduacao == 'Contramestre' ? 'selected' : '' }}>Contramestre</option>
                        <option value="Professor" {{ $docente->graduacao == 'Professor' ? 'selected' : '' }}>Professor(a)</option>
                        <option value="Instrutor" {{ $docente->graduacao == 'Instrutor' ? 'selected' : '' }}>Instrutor(a)</option>
                        <option value="Monitor" {{ $docente->graduacao == 'Monitor' ? 'selected' : '' }}>Monitor(a)</option>
                    </select>
                </div>
                <div class="form-group col-4"><label>Unidade / Filial sob Responsabilidade *</label><input type="text" name="unidade_responsavel" class="form-control" value="{{ $docente->unidade_responsavel }}" required></div>
                <div class="form-group col-2"><label>Tempo de Prática</label><input type="text" name="tempo_pratica" class="form-control" value="{{ $docente->tempo_pratica }}"></div>
                <div class="form-group col-3"><label>Data de Início/Admissão *</label><input type="date" name="data_admissao" class="form-control" value="{{ $docente->data_admissao }}" required></div>
                
                <div class="form-group col-12" style="margin-top: 10px;">
                    <label>Status do Vínculo Docente *</label>
                    <select name="status" class="form-control" required>
                        <option value="1" {{ $docente->status == '1' ? 'selected' : '' }}>Ativo (Ministrando aulas)</option>
                        <option value="0" {{ $docente->status == '0' ? 'selected' : '' }}>Inativo / Afastado</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-clipboard-list"></i> 3. Observações</div>
            <div class="form-grid">
                <div class="form-group col-12"><label>Resumo Curricular / Notas Técnicas</label><textarea name="observacoes" class="form-control" rows="3">{{ $docente->observacoes }}</textarea></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('docentes.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Alterações</button>
        </div>
    </form>
@endsection