<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berimbau - Gestão de Capoeira</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/modern_style.css') }}">
</head>
<body>

    <aside class="sidebar-moderna">
        <div class="sidebar-logo">
            <i class="fas fa-drum"></i>
            <span>Berimbau</span>
        </div>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="{{ route('alunos.create') }}" class="nav-item"><i class="fas fa-user-plus"></i> Novo Aluno</a>
            <a href="#" class="nav-item"><i class="fas fa-users"></i> Listar Alunos</a>
            <a href="#" class="nav-item"><i class="fas fa-book-open"></i> Diário de Aula</a>
            <a href="#" class="nav-item"><i class="fas fa-trophy"></i> Competições</a>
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
            @yield('content')
        </section>
    </main>

</body>
</html>