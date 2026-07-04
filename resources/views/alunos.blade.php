<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Capoeira 2026 - Evolution</title>
    <style>
        :root {
            --primary: #475569;
            --secondary: #0f172a;
            --success: #22c55e;
            --danger: #ef4444;
            --border: #e2e8f0;
            --bg: #f8fafc;
        }

        body { font-family: 'Segoe UI', system-ui, sans-serif; background-color: var(--bg); color: #334155; padding: 20px; margin: 0; font-size: 14px; }
        .container { max-width: 950px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .stat-card { background: #fff; border: 1px solid var(--border); padding: 15px; border-radius: 8px; text-align: center; }
        .stat-card span { display: block; font-size: 1.5rem; font-weight: bold; color: var(--secondary); }
        .stat-card label { font-size: 0.75rem; color: #64748b; text-transform: uppercase; }

        h2 { text-align: center; text-transform: uppercase; border-bottom: 2px solid var(--secondary); padding-bottom: 10px; margin-top: 0; }
        h4 { color: var(--primary); border-left: 4px solid var(--secondary); padding-left: 10px; margin: 25px 0 15px 0; background: #f1f5f9; padding-top: 5px; padding-bottom: 5px; }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; }
        .form-group { margin-bottom: 12px; }
        .full { grid-column: 1 / -1; }
        
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 0.8rem; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 0.9rem; }
        input:focus, textarea:focus { border-color: var(--primary); outline: none; }
        
        .required::after { content: " *"; color: var(--danger); }
        
        .btn-area { display: flex; gap: 10px; margin-top: 25px; border-top: 1px solid var(--border); padding-top: 20px; }
        .btn { padding: 12px 20px; border: 1px solid #cbd5e1; border-radius: 6px; font-weight: 600; cursor: pointer; transition: 0.2s; font-size: 0.85rem; text-transform: uppercase; display: inline-block; text-align: center; text-decoration: none; }
        .btn-save { background: var(--primary); color: white; border: none; flex: 2; }
        .btn-export { background: #f1f5f9; color: var(--primary); flex: 1; }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 6px; color: white; font-weight: bold; text-align: center; }
        .alert-success { background-color: var(--success); }
        .alert-danger { background-color: var(--danger); }

        .card-aluno { border: 1px solid var(--border); padding: 15px; margin-top: 10px; border-radius: 8px; position: relative; transition: 0.2s; background: white; }
        .card-aluno:hover { border-color: var(--primary); box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .actions { position: absolute; top: 10px; right: 10px; display: flex; gap: 5px; }
        .btn-small { padding: 5px 10px; font-size: 11px; border-radius: 4px; cursor: pointer; border: 1px solid #cbd5e1; background: white; font-weight: bold; }
        .btn-del { color: var(--danger); background: none; }
    </style>
</head>
<body>

<div class="container">
    
    @if(session('sucesso'))
        <div class="alert alert-success">{{ session('sucesso') }}</div>
    @endif
    @if(session('perigo'))
        <div class="alert alert-danger">{{ session('perigo') }}</div>
    @endif

    <div class="stats-grid">
        <div class="stat-card"><span>{{ $alunos->count() }}</span><label>Total Alunos</label></div>
        <div class="stat-card">
            <span>{{ $alunos->filter(fn($a) => str_contains($a->graduacao, 'MESTRE') || str_contains($a->graduacao, 'CONTRAMESTRE'))->count() }}</span>
            <label>Mestres/Contram.</label>
        </div>
        <div class="stat-card"><span>{{ $alunos->whereNotNull('saude')->count() }}</span><label>Alertas de Saúde</label></div>
    </div>

    <h2>Ficha de Matrícula Oficial - 2026</h2>
    
    <form action="{{ route('alunos.store') }}" method="POST">
        @csrf
        
        <h4>1. Identificação Individual</h4>
        <div class="grid">
            <div class="form-group full">
                <label class="required">NOME COMPLETO</label>
                <input type="text" name="nome" required>
            </div>
            <div class="form-group">
                <label>APELIDO</label>
                <input type="text" name="apelido">
            </div>
            <div class="form-group">
                <label class="required">DATA DE NASCIMENTO</label>
                <input type="date" name="nascimento" required>
            </div>
        </div>

        <h4>2. Contato e Endereço</h4>
        <div class="grid">
            <div class="form-group">
                <label class="required">NÚMERO DO CELULAR</label>
                <input type="tel" name="celular" required>
            </div>
            <div class="form-group">
                <label>E-MAIL</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label class="required">NOME DA MÃE</label>
                <input type="text" name="mae" required>
            </div>
            <div class="form-group">
                <label>NOME DO PAI</label>
                <input type="text" name="pai">
            </div>
            <div class="form-group full">
                <label class="required">ENDEREÇO COMPLETO (RUA/BAIRRO/CEP)</label>
                <input type="text" name="endereco" required>
            </div>
            <div class="form-group">
                <label class="required">CIDADE QUE MORA</label>
                <input type="text" name="cidade" required>
            </div>
        </div>

        <h4>3. Dados Técnicos</h4>
        <div class="grid">
            <div class="form-group">
                <label class="required">GRADUAÇÃO</label>
                <select name="graduacao" required>
                    <option>CRUA</option>
                    <option>PONTA CRUA PONTA VERDE (MATERNAL)</option>
                    <option>PONTA CRUA PONTA AMARELA (MATERNAL)</option>
                    <option>PONTA CRUA PONTA AZUL (MATERNAL)</option>
                    <option>PONTAS VERDES (INFANTIL)</option>
                    <option>PONTAS AMARELAS (INFANTIL)</option>
                    <option>PONTAS LARANJAS (INFANTIL)</option>
                    <option>PONTAS AZUL (INFANTIL)</option>
                    <option>PONTAS VERDES/AMARELA (INFANTIL)</option>
                    <option>CRUA E VERDE</option>
                    <option>CRUA E AMARELA</option>
                    <option>CRUA E LARANJA</option>
                    <option>CRUA E AZUL</option>
                    <option>AMARELA</option>
                    <option>LARANJA</option>
                    <option>VERDE (GRADUADO (A))</option>
                    <option>AZUL (GRADUADO (A))</option>
                    <option>ROXA (INSTRUTOR (A))</option>
                    <option>ROXA E MARROM (PROFESSOR(A))</option>
                    <option>MARROM (PROFESSOR(A))</option>
                    <option>MARROM E VERMELHA (CONTRAMESTRE (A))</option>
                    <option>VERMELHA (MESTRE (A))</option>
                </select>
            </div>
            <div class="form-group">
                <label class="required">DOCENTE</label>
                <select name="docente" required>
                    <option value="">Selecione...</option>
                    <option value="">Selecione...</option>
                    <option>MESTRE BIRO</option>
                    <option>MESTRE KOSKORÃO</option>
                    <option>CONTRAMESTRE GALEGO</option>
                    <option>CONTRAMESTRE MUTUM</option>
                    <option>CONTRAMESTRE CHIQUINHO</option>
                    <option>CONTRAMESTRE AMENDOIM</option>
                    <option>CONTRAMESTRE COYOT</option>
                    <option>PROFESSOR TUIUIÚ</option>
                    <option>PROFESSOR RAFAEL</option>
                    <option>PROFESSORA CIGANA</option>
                    <option>PROFESSOR CAVALLO</option>
                    <option>PROFESSOR SAGUI</option>
                    <option>PROFESSOR CALADO</option>
                    <option>INSTRUTOR ESQUILO</option>
                    <option>INSTRUTORA SEREIA</option>
                    <option>GRADUADO DUDU</option>
                    <option>GRADUADO GUERREIRO</option>
                    <option>GRADUADO BIG</option>
                    <option>GRADUADO PINÓQUIO</option>
                    <option>OUTRO</option>
                </select>
            </div>
            <div class="form-group full">
                <label class="required">LOCAL (CAS) / CIDADE DE TREINO</label>
                <input type="text" name="local" required>
            </div>
        </div>

        <h4>4. Saúde e Cuidados</h4>
        <div class="form-group">
            <label>POSSUI ALGUM CUIDADO QUE OS DOCENTES PRECISAM SE ATENTAR?</label>
            <textarea name="saude" rows="2" placeholder="Descreva aqui alergias, problemas respiratórios..."></textarea>
        </div>

        <div class="btn-area">
            <button type="submit" class="btn btn-save">SALVAR MATRÍCULA</button>
        </div>
    </form>

    <div class="lista-container" style="margin-top: 30px;">
        <h3>Alunos Cadastrados (Do Banco de Dados MySQL)</h3>
        
        @forelse($alunos as $aluno)
            <div class="card-aluno">
                <div class="actions">
                    <form action="{{ route('alunos.destroy', $aluno->id) }}" method="POST" onsubmit="return confirm('Deseja realmente excluir este registro?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-small btn-del">X</button>
                    </form>
                </div>
                <strong>{{ strtoupper($aluno->nome) }}</strong> @if($aluno->apelido) ({{ $aluno->apelido }}) @endif <br>
                <small>{{ $aluno->graduacao }} | 📱 {{ $aluno->celular }} | 📍 {{ $aluno->cidade }}</small>
                @if($aluno->saude)
                    <br><small style="color:var(--danger)">⚠️ <strong>Saúde:</strong> {{ $aluno->saude }}</small>
                @endif
            </div>
        @empty
            <p>Nenhum aluno cadastrado no momento.</p>
        @endforelse
    </div>
</div>

</body>
</html>