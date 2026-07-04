

<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Detalhes da Aula</h1>
            <p>Registro pedagógico efetuado por <?php echo e($diario->user->name); ?>.</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="<?php echo e(route('diarios.imprimir', $diario->id)); ?>" target="_blank" class="btn" style="background-color: #059669; color: white;"><i class="fas fa-print"></i> Imprimir</a>
            <a href="<?php echo e(route('diarios.edit', $diario->id)); ?>" class="btn btn-primary"><i class="fas fa-edit"></i> Editar Registro</a>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-info-circle"></i> Resumo Técnico da Aula</div>
        <div class="form-grid">
            <div class="form-group col-4"><label>Data da Aula</label><div class="form-control" style="background: #1e293b;"><?php echo e(date('d/m/Y', strtotime($diario->data_aula))); ?></div></div>
            <div class="form-group col-5"><label>Turma / Unidade</label><div class="form-control" style="background: #1e293b; color: #fbbf24;"><?php echo e($diario->turma_unidade); ?></div></div>
            <div class="form-group col-3"><label>Total de Alunos Presentes</label><div class="form-control" style="background: #1e293b;"><?php echo e($diario->total_alunos); ?></div></div>
            <div class="form-group col-12"><label>Conteúdo Ministrado</label><div class="form-control" style="background: #1e293b; height: auto; min-height: 44px;"><?php echo e($diario->conteudo); ?></div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-comment-alt"></i> Observações da Roda / Evolução</div>
        <div style="background: #1e293b; border-radius: 6px; padding: 16px; border: 1px solid var(--border-color); color: var(--text-muted); font-size: 14px; min-height: 80px; line-height: 1.5;">
            <?php echo nl2br(e($diario->observacoes)) ?? '<em>Nenhuma observação lançada para este treino.</em>'; ?>

        </div>
    </div>

    <div class="form-actions">
        <a href="<?php echo e(route('diarios.index')); ?>" class="btn btn-secondary">Voltar para Diários</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/diarios/show.blade.php ENDPATH**/ ?>