

<?php $__env->startSection('content'); ?>
    <?php if(session('status')): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #a7f3d0;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i>
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <div class="welcome-section">
        <h1>Bem-vindo ao Painel</h1>
        <p>Resumo em tempo real da sua escola de capoeira.</p>
    </div>

    <div class="grid-stats">
        <div class="card-stat">
            <div class="info">
                <h3>Alunos Matriculados</h3>
                <p><?php echo e($dadosGerais['totalAlunos']); ?></p>
            </div>
            <div class="icon-box icon-blue"><i class="fas fa-user-graduate"></i></div>
        </div>

        <?php if($usuario->nivel === 'admin'): ?>
        <div class="card-stat">
            <div class="info">
                <h3>Professores / Mestres</h3>
                <p><?php echo e($dadosGerais['totalMestres']); ?></p>
            </div>
            <div class="icon-box icon-amber"><i class="fas fa-user-tie"></i></div>
        </div>
        <?php endif; ?>

        <div class="card-stat">
            <div class="info">
                <h3>Trocas de Corda (Mês)</h3>
                <p><?php echo e($dadosGerais['proximasGraduacoes']); ?></p>
            </div>
            <div class="icon-box icon-green"><i class="fas fa-award"></i></div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/dashboard.blade.php ENDPATH**/ ?>