

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Cadastrar Aluno</h1>
        <p>Preencha os dados abaixo para registrar um novo capoeirista no sistema CAPOEIRANDO.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('alunos.store')); ?>" method="POST">
        <?php echo csrf_field(); ?> 

        <div class="form-section">
            <div class="section-title"><i class="fas fa-id-card"></i> 1. Identificação Individual</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Nome Completo *</label><input type="text" name="nome" class="form-control" value="<?php echo e(old('nome')); ?>" required></div>
                <div class="form-group col-3"><label>Apelido na Capoeira</label><input type="text" name="apelido" class="form-control" value="<?php echo e(old('apelido')); ?>"></div>
                <div class="form-group col-3"><label>Data de Nascimento *</label><input type="date" name="nascimento" class="form-control" value="<?php echo e(old('nascimento')); ?>" required></div>
                
                <div class="form-group col-4"><label>CPF</label><input type="text" name="cpf" class="form-control" placeholder="000.000.000-00" value="<?php echo e(old('cpf')); ?>"></div>
                <div class="form-group col-4"><label>RG</label><input type="text" name="rg" class="form-control" placeholder="00.000.000-0" value="<?php echo e(old('rg')); ?>"></div>
                <div class="form-group col-4">
                    <label>Gênero / Sexo *</label>
                    <select name="sexo" class="form-control" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="M" <?php echo e(old('sexo') == 'M' ? 'selected' : ''); ?>>Masculino</option>
                        <option value="F" <?php echo e(old('sexo') == 'F' ? 'selected' : ''); ?>>Feminino</option>
                        <option value="O" <?php echo e(old('sexo') == 'O' ? 'selected' : ''); ?>>Outro</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-map-marker-alt"></i> 2. Contato e Endereço</div>
            <div class="form-grid">
                <div class="form-group col-4"><label>Celular de Contato *</label><input type="text" name="celular" class="form-control" placeholder="(00) 00000-0000" value="<?php echo e(old('celular')); ?>" required></div>
                <div class="form-group col-8"><label>E-mail</label><input type="email" name="email" class="form-control" placeholder="exemplo@email.com" value="<?php echo e(old('email')); ?>"></div>
                <div class="form-group col-6"><label>Nome da Mãe *</label><input type="text" name="mae" class="form-control" value="<?php echo e(old('mae')); ?>" required></div>
                <div class="form-group col-6"><label>Nome do Pai</label><input type="text" name="pai" class="form-control" value="<?php echo e(old('pai')); ?>"></div>
                <div class="form-group col-8"><label>Endereço Residencial *</label><input type="text" name="endereco" class="form-control" placeholder="Rua, Número, Bairro" value="<?php echo e(old('endereco')); ?>" required></div>
                <div class="form-group col-4"><label>Cidade *</label><input type="text" name="cidade" class="form-control" value="<?php echo e(old('cidade')); ?>" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-award"></i> 3. Dados Técnicos da Capoeira</div>
            <div class="form-grid">
                <div class="form-group col-6">
                    <label>Graduação Atual (Corda) *</label>
                    <select name="graduacao" class="form-control" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="Crua" <?php echo e(old('graduacao') == 'Crua' ? 'selected' : ''); ?>>Crua / Iniciante</option>
                        <option value="Amarela" <?php echo e(old('graduacao') == 'Amarela' ? 'selected' : ''); ?>>Amarela</option>
                        <option value="Laranja" <?php echo e(old('graduacao') == 'Laranja' ? 'selected' : ''); ?>>Laranja</option>
                        <option value="Verde" <?php echo e(old('graduacao') == 'Verde' ? 'selected' : ''); ?>>Verde</option>
                        <option value="Azul" <?php echo e(old('graduacao') == 'Azul' ? 'selected' : ''); ?>>Azul</option>
                    </select>
                </div>
                <div class="form-group col-6"><label>Local de Treino / Filial *</label><input type="text" name="local" class="form-control" placeholder="Ex: Unidade Centro" value="<?php echo e(old('local')); ?>" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-heartbeat"></i> 4. Saúde e Contatos de Emergência</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Contato de Emergência (Telefone) *</label><input type="text" name="telefone_emergencia" class="form-control" placeholder="(00) 00000-0000" value="<?php echo e(old('telefone_emergencia')); ?>" required></div>
                <div class="form-group col-6"><label>Falar com (Nome / Parentesco) *</label><input type="text" name="contato_emergencia_nome" class="form-control" placeholder="Ex: Maria (Esposa)" value="<?php echo e(old('contato_emergencia_nome')); ?>" required></div>
                <div class="form-group col-12"><label>Informações de Saúde relevantes (Alergias, Problemas cardíacos, Lesões)</label><textarea name="saude" class="form-control" placeholder="Caso possua alguma restrição médica, descreva aqui..."><?php echo e(old('saude')); ?></textarea></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('alunos.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Concluir Cadastro</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/alunos/create.blade.php ENDPATH**/ ?>