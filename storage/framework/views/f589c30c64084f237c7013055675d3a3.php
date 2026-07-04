<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berimbau - Sistema</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chamando o nosso arquivo CSS único e global -->
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>

    <!-- SIDEBAR FIXA -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-drum"></i> Capoeirando
        </div>
        <nav class="sidebar-menu">
            <div class="menu-category">
                <i class="fas fa-folder-open"></i> Cadastro de Pessoas
            </div>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="<?php echo e(route('alunos.index')); ?>" class="menu-link <?php echo e(Request::is('alunos*') ? 'active' : ''); ?>">
                        <i class="fas fa-user-graduate"></i> Alunos
                    </a>
                </li>
                <li class="menu-item">
                    <a href="<?php echo e(route('docentes.index')); ?>" class="menu-link <?php echo e(Request::is('docentes*') ? 'active' : ''); ?>">
                        <i class="fas fa-chalkboard-teacher"></i> Docentes
                    </a>
                </li>
                <?php if(Auth::user()->nivel === 'admin'): ?>
                <li class="menu-item">
                    <a href="<?php echo e(route('usuarios.index')); ?>" class="menu-link <?php echo e(Request::is('usuarios*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i> Usuários
                    </a>
                </li>
                <?php endif; ?>
                <li class="menu-item">
                    <a href="<?php echo e(route('diarios.index')); ?>" class="menu-link <?php echo e(Request::is('diarios*') ? 'active' : ''); ?>">
                        <i class="fas fa-book-open"></i> Diário de Aula
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- CONTEÚDO DINÂMICO -->
    <main class="main-content">
        <header class="topbar">
            <div class="user-menu">
                <span>Olá, <strong><?php echo e(Auth::user()->name); ?></strong> <span class="badge-nivel"><?php echo e(Auth::user()->nivel); ?></span></span>
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</button>
                </form>
            </div>
        </header>

        <div class="container-fluid">
            <!-- Aqui o Laravel injeta o conteúdo específico de cada página -->
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

</body>
</html><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/layouts/app.blade.php ENDPATH**/ ?>