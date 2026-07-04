

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Novo Usuário</h1>
        <p>Cadastre uma nova credencial e defina o perfil de acesso no sistema CAPOEIRANDO.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('usuarios.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-user-shield"></i> Dados de Acesso do Perfil</div>
            <div class="form-grid">
                <!-- Linha 1: Nome (6) + E-mail (6) = 12 -->
                <div class="form-group col-6">
                    <label for="name">Nome Completo *</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo e(old('name')); ?>" placeholder="Ex: Mestre Camisa" required>
                </div>

                <div class="form-group col-6">
                    <label for="email">E-mail (Login) *</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="nome@exemplo.com" required>
                </div>

                <!-- Linha 2: Perfil de Acesso (12) = 12 -->
                <div class="form-group col-12">
                    <label for="nivel">Perfil de Acesso *</label>
                    <select id="nivel" name="nivel" class="form-control" required>
                        <option value="" disabled selected>Selecione o nível...</option>
                        <option value="admin" <?php echo e(old('nivel') == 'admin' ? 'selected' : ''); ?>>Administrador (Acesso Total)</option>
                        <option value="docente" <?php echo e(old('nivel') == 'docente' ? 'selected' : ''); ?>>Docente / Mestre (Acesso Limitado)</option>
                        <option value="aluno" <?php echo e(old('nivel') == 'aluno' ? 'selected' : ''); ?>>Aluno (Acesso à Área do Aluno)</option>
                    </select>
                </div>

                <!-- Linha 3: Senha (6) + Confirmação (6) = 12 -->
                <div class="form-group col-6">
                    <label for="password">Senha de Acesso *</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo de 6 caracteres" required>
                </div>

                <div class="form-group col-6">
                    <label for="password_confirmation">Confirmar Senha *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Digite a senha novamente" required>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('usuarios.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Criar Usuário</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/usuarios/create.blade.php ENDPATH**/ ?>