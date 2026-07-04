

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Cadastrar Docente</h1>
        <p>Insira os dados profissionais e de graduação do novo instrutor ou mestre no sistema CAPOEIRANDO.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('docentes.store')); ?>" method="POST">
        <?php echo csrf_field(); ?> 

        <div class="form-section">
            <div class="section-title"><i class="fas fa-user-tie"></i> 1. Informações Pessoais</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Nome Completo *</label><input type="text" name="nome" class="form-control" value="<?php echo e(old('nome')); ?>" required></div>
                <div class="form-group col-3"><label>Apelido na Capoeira</label><input type="text" name="apelido" class="form-control" value="<?php echo e(old('apelido')); ?>"></div>
                <div class="form-group col-3"><label>Data de Nascimento *</label><input type="date" name="nascimento" class="form-control" value="<?php echo e(old('nascimento')); ?>" required></div>
                
                <div class="form-group col-4"><label>CPF *</label><input type="text" name="cpf" class="form-control" placeholder="000.000.000-00" value="<?php echo e(old('cpf')); ?>" required></div>
                <div class="form-group col-4"><label>RG</label><input type="text" name="rg" class="form-control" placeholder="00.000.000-0" value="<?php echo e(old('rg')); ?>"></div>
                <div class="form-group col-4"><label>Celular de Contato *</label><input type="text" name="celular" class="form-control" placeholder="(00) 00000-0000" value="<?php echo e(old('celular')); ?>" required></div>
                
                <div class="form-group col-12"><label>E-mail Corporativo / Pessoal *</label><input type="email" name="email" class="form-control" placeholder="mestre@capoeirando.com" value="<?php echo e(old('email')); ?>" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-graduation-cap"></i> 2. Histórico e Titulação Técnica</div>
            <div class="form-grid">
                <div class="form-group col-3">
                    <label>Titulação / Graduação Atual *</label>
                    <select name="graduacao" class="form-control" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="Mestre" <?php echo e(old('graduacao') == 'Mestre' ? 'selected' : ''); ?>>Mestre</option>
                        <option value="Contramestre" <?php echo e(old('graduacao') == 'Contramestre' ? 'selected' : ''); ?>>Contramestre</option>
                        <option value="Professor" <?php echo e(old('graduacao') == 'Professor' ? 'selected' : ''); ?>>Professor(a)</option>
                        <option value="Instrutor" <?php echo e(old('graduacao') == 'Instrutor' ? 'selected' : ''); ?>>Instrutor(a)</option>
                        <option value="Monitor" <?php echo e(old('graduacao') == 'Monitor' ? 'selected' : ''); ?>>Monitor(a)</option>
                    </select>
                </div>
                <div class="form-group col-4"><label>Unidade / Filial sob Responsabilidade *</label><input type="text" name="unidade_responsavel" class="form-control" placeholder="Ex: Filial Centro / Matriz" value="<?php echo e(old('unidade_responsavel')); ?>" required></div>
                <div class="form-group col-2"><label>Tempo de Prática</label><input type="text" name="tempo_pratica" class="form-control" placeholder="Ex: 20 anos" value="<?php echo e(old('tempo_pratica')); ?>"></div>
                <div class="form-group col-3"><label>Data de Início/Admissão *</label><input type="date" name="data_admissao" class="form-control" value="<?php echo e(old('data_admissao', date('Y-m-d'))); ?>" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-clipboard-list"></i> 3. Observações de Contratação / Histórico</div>
            <div class="form-grid">
                <div class="form-group col-12"><label>Resumo Curricular / Notas Técnicas</label><textarea name="observacoes" class="form-control" rows="3" placeholder="Informações relevantes sobre a trajetória do docente..."><?php echo e(old('observacoes')); ?></textarea></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('docentes.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Registrar Docente</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/docentes/create.blade.php ENDPATH**/ ?>