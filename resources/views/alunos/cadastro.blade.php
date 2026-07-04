<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berimbau - Cadastro de Aluno</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Variáveis de Cores Confortáveis (Estilo Slate/Warm) */
        :root {
            --bg-app: #f8fafc;          /* Fundo suave que não agride os olhos */
            --bg-card: #ffffff;
            --sidebar-bg: #1e293b;     /* Azul escuro acinzentado relaxante */
            --text-main: #0f172a;      /* Leitura perfeita */
            --text-muted: #64748b;     /* Informações secundárias */
            --primary: #3b82f6;        /* Azul corporativo suave */
            --border-color: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-app);
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Estrutura Sidebar */
        .sidebar-moderna {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: #f1f5f9;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 40px;
            color: #ffffff;
        }

        .sidebar-logo i {
            color: #f59e0b;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .nav-item:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .nav-item.active {
            color: #ffffff;
            background-color: var(--primary);
        }

        /* Área de Conteúdo Principal */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .topbar-moderna {
            height: 70px;
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 32px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .avatar-header {
            width: 36px;
            height: 36px;
            background-color: #e2e8f0;
            color: var(--text-main);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .content-body {
            padding: 32px;
        }

        /* Estilos de Formulários (Evita Amontoamento) */
        .card-formulario {
            background: var(--bg-card);
            border-radius: 12px;
            padding: 32px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            max-width: 800px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        .form-control {
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: inherit;
            font-size: 15px;
            background-color: #fafafa;
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .btn-salvar {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-salvar:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body>

    <aside class="sidebar-moderna">
        <div class="sidebar-logo">
            <i class="fas fa-drum"></i>
            <span>Berimbau</span>
        </div>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="#" class="nav-item active"><i class="fas fa-user-plus"></i> Novo Aluno</a>
            <a href="#" class="nav-item"><i class="fas fa-users"></i> Listar Alunos</a>
            <a href="#" class="nav-item"><i class="fas fa-book-open"></i> Diário de Aula</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar-moderna">
            <div class="user-profile">
                <span>Olá, <strong>Diego César</strong></span>
                <div class="avatar-header">DC</div>
            </div>
        </header>

        <section class="content-body">
            <div class="card-formulario">
                <div style="margin-bottom: 24px;">
                    <h2 style="font-size: 22px; font-weight: 700; margin-bottom: 4px;">Ficha de Matrícula</h2>
                    <p style="color: var(--text-muted); font-size: 14px;">Insira os dados cadastrais do novo aluno.</p>
                </div>

                <form action="#" method="POST">
                    @csrf

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="nome">Nome Completo</label>
                            <input type="text" id="nome" name="nome" class="form-control" placeholder="Ex: Nome do Aluno" required>
                        </div>

                        <div class="form-group">
                            <label for="apelido">Apelido na Capoeira</label>
                            <input type="text" id="apelido" name="apelido" class="form-control" placeholder="Ex: Relâmpago">
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="nome@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="graduacao">Graduação Inicial</label>
                            <select id="graduacao" name="graduacao" class="form-control" required>
                                <option value="">Selecione uma corda...</option>
                                <option value="Sem Corda">Sem Corda (Iniciante)</option>
                                <option value="Verde">Verde</option>
                                <option value="Amarela">Amarela</option>
                                <option value="Azul">Azul</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-top: 30px; display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn-salvar">
                            <i class="fas fa-save" style="margin-right: 8px;"></i> Cadastrar Aluno
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

</body>
</html>