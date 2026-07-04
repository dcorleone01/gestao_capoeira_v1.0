

<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div>
            <h1>Diário de Aula</h1>
            <p>Registro pedagógico e evolução dos treinos de capoeira.</p>
        </div>
        <a href="<?php echo e(route('diarios.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Registro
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
        <?php if($diarios->isEmpty()): ?>
            <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                <i class="fas fa-book-open" style="font-size: 40px; margin-bottom: 16px; display: block;"></i>
                Nenhum diário de aula lançado até o momento.
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted);">
                        <th style="padding: 16px 12px; font-weight: 600;">Data</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Turma / Unidade</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Conteúdo Ministrado</th>
                        <th style="padding: 16px 12px; font-weight: 600; text-align: center;">Alunos</th>
                        <?php if(auth()->user()->nivel === 'admin'): ?>
                            <th style="padding: 16px 12px; font-weight: 600;">Docente</th>
                        <?php endif; ?>
                        <th style="padding: 16px 12px; font-weight: 600; text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $diarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $diario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.backgroundColor='#24334c'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 14px 12px; font-weight: 500;"><?php echo e(date('d/m/Y', strtotime($diario->data_aula))); ?></td>
                            <td style="padding: 14px 12px; color: #fbbf24; font-weight: 500;"><?php echo e($diario->turma_unidade); ?></td>
                            <td style="padding: 14px 12px; color: var(--text-muted);"><?php echo e(Str::limit($diario->conteudo, 40)); ?></td>
                            <td style="padding: 14px 12px; text-align: center;">
                                <span style="background-color: #1e3a8a; color: #93c5fd; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                    <?php echo e($diario->total_alunos); ?>

                                </span>
                            </td>
                            <?php if(auth()->user()->nivel === 'admin'): ?>
                                <td style="padding: 14px 12px; font-size: 13px; color: #a7f3d0;"><?php echo e($diario->user->name); ?></td>
                            <?php endif; ?>
                            <td style="padding: 14px 12px; text-align: center;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="<?php echo e(route('diarios.show', $diario->id)); ?>" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" title="Ver Detalhes"><i class="fas fa-eye"></i></a>
                                    <a href="<?php echo e(route('diarios.edit', $diario->id)); ?>" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #d97706; color: white;" title="Editar"><i class="fas fa-edit"></i></a>
                                    
                                    <a href="<?php echo e(route('diarios.imprimir', $diario->id)); ?>" target="_blank" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #059669; color: white;" title="Imprimir Diário">
                                        <i class="fas fa-print"></i>
                                    </a>

                                    <form action="<?php echo e(route('diarios.destroy', $diario->id)); ?>" method="POST" onsubmit="return confirm('Tem certeza que deseja apagar permanentemente este registro de aula?');" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #dc2626; color: white;" title="Excluir"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/diarios/index.blade.php ENDPATH**/ ?>