

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Editar Docente: <?php echo e($docente->nome); ?></h1>
        <p>Atualize as informações cadastrais ou técnicas abaixo no sistema CAPOEIRANDO.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('docentes.update', $docente->id)); ?>" method="POST">
        <?php echo csrf_field(); ?> 
        <?php echo method_field('PUT'); ?>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-user-tie"></i> 1. Informações Pessoais</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Nome Completo *</label><input type="text" name="nome" class="form-control" value="<?php echo e($docente->nome); ?>" required></div>
                <div class="form-group col-3"><label>Apelido na Capoeira</label><input type="text" name="apelido" class="form-control" value="<?php echo e($docente->apelido); ?>"></div>
                <div class="form-group col-3"><label>Data de Nascimento *</label><input type="date" name="nascimento" class="form-control" value="<?php echo e($docente->nascimento); ?>" required></div>
                
                <div class="form-group col-4"><label>CPF *</label><input type="text" name="cpf" class="form-control" value="<?php echo e($docente->cpf); ?>" required></div>
                <div class="form-group col-4"><label>RG</label><input type="text" name="rg" class="form-control" value="<?php echo e($docente->rg); ?>"></div>
                <div class="form-group col-4"><label>Celular de Contato *</label><input type="text" name="celular" class="form-control" value="<?php echo e($docente->celular); ?>" required></div>
                
                <div class="form-group col-12"><label>E-mail *</label><input type="email" name="email" class="form-control" value="<?php echo e($docente->email); ?>" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-graduation-cap"></i> 2. Histórico, Titulação e Situação</div>
            <div class="form-grid">
                <div class="form-group col-3">
                    <label>Titulação / Graduação Atual *</label>
                    <select name="graduacao" class="form-control" required>
                        <option value="Mestre" <?php echo e($docente->graduacao == 'Mestre' ? 'selected' : ''); ?>>Mestre</option>
                        <option value="Contramestre" <?php echo e($docente->graduacao == 'Contramestre' ? 'selected' : ''); ?>>Contramestre</option>
                        <option value="Professor" <?php echo e($docente->graduacao == 'Professor' ? 'selected' : ''); ?>>Professor(a)</option>
                        <option value="Instrutor" <?php echo e($docente->graduacao == 'Instrutor' ? 'selected' : ''); ?>>Instrutor(a)</option>
                        <option value="Monitor" <?php echo e($docente->graduacao == 'Monitor' ? 'selected' : ''); ?>>Monitor(a)</option>
                    </select>
                </div>
                <div class="form-group col-4"><label>Unidade / Filial sob Responsabilidade *</label><input type="text" name="unidade_responsavel" class="form-control" value="<?php echo e($docente->unidade_responsavel); ?>" required></div>
                <div class="form-group col-2"><label>Tempo de Prática</label><input type="text" name="tempo_pratica" class="form-control" value="<?php echo e($docente->tempo_pratica); ?>"></div>
                <div class="form-group col-3"><label>Data de Início/Admissão *</label><input type="date" name="data_admissao" class="form-control" value="<?php echo e($docente->data_admissao); ?>" required></div>
                
                <div class="form-group col-12" style="margin-top: 10px;">
                    <label>Status do Vínculo Docente *</label>
                    <select name="status" class="form-control" required>
                        <option value="1" <?php echo e($docente->status == '1' ? 'selected' : ''); ?>>Ativo (Ministrando aulas)</option>
                        <option value="0" <?php echo e($docente->status == '0' ? 'selected' : ''); ?>>Inativo / Afastado</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-clipboard-list"></i> 3. Observações</div>
            <div class="form-grid">
                <div class="form-group col-12"><label>Resumo Curricular / Notas Técnicas</label><textarea name="observacoes" class="form-control" rows="3"><?php echo e($docente->observacoes); ?></textarea></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('docentes.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Alterações</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/docentes/edit.blade.php ENDPATH**/ ?>