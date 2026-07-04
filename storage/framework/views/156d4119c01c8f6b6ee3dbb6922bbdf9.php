

<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div>
            <h1>Corpo Docente</h1>
            <p>Gerencie os Mestres, Professores e Instrutores vinculados à escola.</p>
        </div>
        <a href="<?php echo e(route('docentes.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Docente
        </a>
    </div>

    <?php if(session('status')): ?>
        <div style="background-color: #064e3b; color: #34d399; padding: 14px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; border: 1px solid #047857;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i>
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <div class="form-section" style="padding: 12px; overflow-x: auto;">
        <?php if($docentes->isEmpty()): ?>
            <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                <i class="fas fa-chalkboard-teacher" style="font-size: 40px; margin-bottom: 16px; display: block;"></i>
                Nenhum docente cadastrado até o momento.
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted);">
                        <th style="padding: 16px 12px; font-weight: 600;">Nome</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Apelido</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Graduação</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Filial / Unidade</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Celular</th>
                        
                        <!-- 1. O TH DE AÇÕES ENTRA AQUI: -->
                        <th style="padding: 16px 12px; font-weight: 600; text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $docentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $docente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.backgroundColor='#24334c'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 14px 12px; font-weight: 500;"><?php echo e($docente->nome); ?></td>
                            <td style="padding: 14px 12px; color: #fbbf24; font-weight: 500;"><?php echo e($docente->apelido ?? '-'); ?></td>
                            <td style="padding: 14px 12px;">
                                <span style="background-color: #7c2d12; color: #fde68a; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                    <?php echo e($docente->graduacao); ?>

                                </span>
                            </td>
                            <td style="padding: 14px 12px; color: var(--text-muted);"><?php echo e($docente->unidade_responsavel); ?></td>
                            <td style="padding: 14px 12px; color: var(--text-muted);"><?php echo e($docente->celular); ?></td>
                            
                           
                            <!-- 2. AS CÉLULAS COM OS BOTÕES ENTRAM AQUI: -->
                            <td style="padding: 14px 12px; text-align: center;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <a href="<?php echo e(route('docentes.show', $docente->id)); ?>" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" title="Visualizar Ficha">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="<?php echo e(route('docentes.edit', $docente->id)); ?>" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #d97706; color: white;" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <a href="<?php echo e(route('docentes.imprimir', $docente->id)); ?>" target="_blank" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #059669; color: white;" title="Imprimir Ficha">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/docentes/index.blade.php ENDPATH**/ ?>