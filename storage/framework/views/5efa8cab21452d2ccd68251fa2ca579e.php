

<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Ficha do Aluno: <?php echo e($aluno->nome); ?></h1>
            <p>Cadastrado por <?php echo e($aluno->docente_nome); ?> em <?php echo e($aluno->created_at->format('d/m/Y')); ?></p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="<?php echo e(route('alunos.imprimir', $aluno->id)); ?>" target="_blank" class="btn" style="background-color: #059669; color: white;"><i class="fas fa-print"></i> Imprimir</a>
            <a href="<?php echo e(route('alunos.edit', $aluno->id)); ?>" class="btn btn-primary"><i class="fas fa-edit"></i> Editar Dados</a>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-id-card"></i> Dados de Identificação</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>Nome Completo</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->nome); ?></div></div>
            <div class="form-group col-3"><label>Apelido</label><div class="form-control" style="background: #1e293b; color: #fbbf24;"><?php echo e($aluno->apelido ?? 'Não Informado'); ?></div></div>
            <div class="form-group col-3"><label>Data de Nascimento</label><div class="form-control" style="background: #1e293b;"><?php echo e(date('d/m/Y', strtotime($aluno->nascimento))); ?></div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-map-marker-alt"></i> Contato e Família</div>
        <div class="form-grid">
            <div class="form-group col-4"><label>Celular</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->celular); ?></div></div>
            <div class="form-group col-8"><label>E-mail</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->email ?? 'Não cadastrado'); ?></div></div>
            <div class="form-group col-6"><label>Nome da Mãe</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->mae); ?></div></div>
            <div class="form-group col-6"><label>Nome do Pai</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->pai ?? 'Não Informado'); ?></div></div>
            <div class="form-group col-8"><label>Endereço</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->endereco); ?></div></div>
            <div class="form-group col-4"><label>Cidade</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->cidade); ?></div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-award"></i> Histórico Técnico & Saúde</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>Graduação Atual (Corda)</label><div class="form-control" style="background: #1e293b; font-weight: bold; color: #60a5fa;"><?php echo e($aluno->graduacao); ?></div></div>
            <div class="form-group col-6"><label>Local de Treino / Filial</label><div class="form-control" style="background: #1e293b;"><?php echo e($aluno->local); ?></div></div>
            <div class="form-group col-12"><label>Restrições de Saúde / Alergias</label><div class="form-control" style="background: #1e293b; min-height: 60px;"><?php echo e($aluno->saude ?? 'Nenhuma restrição médica informada.'); ?></div></div>
        </div>
    </div>

    <div class="form-actions">
        <a href="<?php echo e(route('alunos.index')); ?>" class="btn btn-secondary">Voltar para Listagem</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/alunos/show.blade.php ENDPATH**/ ?>