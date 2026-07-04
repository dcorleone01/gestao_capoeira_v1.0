@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Cadastrar Docente</h1>
        <p>Insira os dados profissionais e de graduação do novo instrutor ou mestre no sistema CAPOEIRANDO.</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('docentes.store') }}" method="POST">
        @csrf 

        <div class="form-section">
            <div class="section-title"><i class="fas fa-user-tie"></i> 1. Informações Pessoais</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Nome Completo *</label><input type="text" name="nome" class="form-control" value="{{ old('nome') }}" required></div>
                <div class="form-group col-3"><label>Apelido na Capoeira</label><input type="text" name="apelido" class="form-control" value="{{ old('apelido') }}"></div>
                <div class="form-group col-3"><label>Data de Nascimento *</label><input type="date" name="nascimento" class="form-control" value="{{ old('nascimento') }}" required></div>
                
                <div class="form-group col-4"><label>CPF *</label><input type="text" name="cpf" class="form-control" placeholder="000.000.000-00" value="{{ old('cpf') }}" required></div>
                <div class="form-group col-4"><label>RG</label><input type="text" name="rg" class="form-control" placeholder="00.000.000-0" value="{{ old('rg') }}"></div>
                <div class="form-group col-4"><label>Celular de Contato *</label><input type="text" name="celular" class="form-control" placeholder="(00) 00000-0000" value="{{ old('celular') }}" required></div>
                
                <div class="form-group col-12"><label>E-mail Corporativo / Pessoal *</label><input type="email" name="email" class="form-control" placeholder="mestre@capoeirando.com" value="{{ old('email') }}" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-graduation-cap"></i> 2. Histórico e Titulação Técnica</div>
            <div class="form-grid">
                <div class="form-group col-3">
                    <label>Titulação / Graduação Atual *</label>
                    <select name="graduacao" class="form-control" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="Mestre" {{ old('graduacao') == 'Mestre' ? 'selected' : '' }}>Mestre</option>
                        <option value="Contramestre" {{ old('graduacao') == 'Contramestre' ? 'selected' : '' }}>Contramestre</option>
                        <option value="Professor" {{ old('graduacao') == 'Professor' ? 'selected' : '' }}>Professor(a)</option>
                        <option value="Instrutor" {{ old('graduacao') == 'Instrutor' ? 'selected' : '' }}>Instrutor(a)</option>
                        <option value="Monitor" {{ old('graduacao') == 'Monitor' ? 'selected' : '' }}>Monitor(a)</option>
                    </select>
                </div>
                <div class="form-group col-4"><label>Unidade / Filial sob Responsabilidade *</label><input type="text" name="unidade_responsavel" class="form-control" placeholder="Ex: Filial Centro / Matriz" value="{{ old('unidade_responsavel') }}" required></div>
                <div class="form-group col-2"><label>Tempo de Prática</label><input type="text" name="tempo_pratica" class="form-control" placeholder="Ex: 20 anos" value="{{ old('tempo_pratica') }}"></div>
                <div class="form-group col-3"><label>Data de Início/Admissão *</label><input type="date" name="data_admissao" class="form-control" value="{{ old('data_admissao', date('Y-m-d')) }}" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-clipboard-list"></i> 3. Observações de Contratação / Histórico</div>
            <div class="form-grid">
                <div class="form-group col-12"><label>Resumo Curricular / Notas Técnicas</label><textarea name="observacoes" class="form-control" rows="3" placeholder="Informações relevantes sobre a trajetória do docente...">{{ old('observacoes') }}</textarea></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('docentes.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Registrar Docente</button>
        </div>
    </form>
@endsection