

<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
    <div>
        <h1>Usuários do Sistema</h1>
        <p>Gerencie as credenciais e permissões de acesso ao painel do Capoeirando!.</p>
    </div>
    <a href="<?php echo e(route('usuarios.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Novo Usuário
    </a>
</div>

    <?php if(session('status')): ?>
        <div style="background-color: #064e3b; color: #34d399; padding: 14px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; border: 1px solid #047857;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i> <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div style="background-color: #7f1d1d; color: #fca5a5; padding: 14px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; border: 1px solid #b91c1c;">
            <i class="fas fa-exclamation-triangle" style="margin-right: 6px;"></i> <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="form-section" style="padding: 12px; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted);">
                    <th style="padding: 16px 12px; font-weight: 600;">Nome do Operador</th>
                    <th style="padding: 16px 12px; font-weight: 600;">E-mail (Login)</th>
                    <th style="padding: 16px 12px; font-weight: 600;">Data de Cadastro</th>
                    <th style="padding: 16px 12px; font-weight: 600; text-align: center;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.backgroundColor='#24334c'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 14px 12px; font-weight: 500;">
                            <?php echo e($user->name); ?> 
                            <?php if(auth()->id() == $user->id): ?> 
                                <span style="font-size: 11px; background: #1e3a8a; color: #93c5fd; padding: 2px 6px; border-radius: 4px; margin-left: 6px;">Você</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 12px; color: var(--text-muted);"><?php echo e($user->email); ?></td>
                        <td style="padding: 14px 12px; color: var(--text-muted);"><?php echo e($user->created_at->format('d/m/Y')); ?></td>
                        <td style="padding: 14px 12px; text-align: center;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="<?php echo e(route('usuarios.show', $user->id)); ?>" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" title="Ver Perfil"><i class="fas fa-eye"></i></a>
                                <a href="<?php echo e(route('usuarios.edit', $user->id)); ?>" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #d97706; color: white;" title="Editar"><i class="fas fa-edit"></i></a>
                                
                                <!-- Botão Excluir com confirmação em JavaScript -->
                                <form action="<?php echo e(route('usuarios.destroy', $user->id)); ?>" method="POST" onsubmit="return confirm('Tem certeza absoluta que deseja remover este usuário? Ele perderá acesso imediato ao sistema.');" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #dc2626; color: white;" title="Excluir Usuário">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/usuarios/index.blade.php ENDPATH**/ ?>