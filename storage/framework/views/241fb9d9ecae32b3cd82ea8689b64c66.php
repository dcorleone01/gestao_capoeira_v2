

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Modificar Usuário</h1>
        <p>Altere os dados de login e nível de acesso no sistema CAPOEIRANDO. Deixe o campo de senha em branco se não quiser alterá-la.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('usuarios.update', $usuario->id)); ?>" method="POST">
        <?php echo csrf_field(); ?> 
        <?php echo method_field('PUT'); ?>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-user-edit"></i> Formulário de Credenciais</div>
            <div class="form-grid">
                <!-- Linha 1: Nome (6) + E-mail (6) = 12 -->
                <div class="form-group col-6"><label>Nome Completo *</label><input type="text" name="name" class="form-control" value="<?php echo e($usuario->name); ?>" required></div>
                <div class="form-group col-6"><label>E-mail de Acesso *</label><input type="email" name="email" class="form-control" value="<?php echo e($usuario->email); ?>" required></div>
                
                <!-- Linha 2: Nível de Acesso (6) + Status da Conta (6) = 12 -->
                <div class="form-group col-6">
                    <label for="nivel">Perfil de Acesso *</label>
                    <select id="nivel" name="nivel" class="form-control" required>
                        <option value="admin" <?php echo e($usuario->nivel == 'admin' ? 'selected' : ''); ?>>Administrador (Acesso Total)</option>
                        <option value="docente" <?php echo e($usuario->nivel == 'docente' ? 'selected' : ''); ?>>Docente / Mestre (Acesso Limitado)</option>
                        <option value="aluno" <?php echo e($usuario->nivel == 'aluno' ? 'selected' : ''); ?>>Aluno (Acesso à Área do Aluno)</option>
                    </select>
                </div>

                <div class="form-group col-6">
                    <label for="status">Status da Conta *</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="1" <?php echo e($usuario->status == '1' ? 'selected' : ''); ?>>Ativo (Acesso Permitido)</option>
                        <option value="0" <?php echo e($usuario->status == '0' ? 'selected' : ''); ?>>Inativo (Acesso Bloqueado)</option>
                    </select>
                </div>

                <!-- Linha 3: Nova Senha Opcional (12) = 12 -->
                <div class="form-group col-12" style="margin-top: 10px;">
                    <label>Nova Senha de Acesso (Opcional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Digite apenas se desejar redefinir a senha deste usuário">
                    <small style="color: var(--text-muted); display: block; margin-top: 4px;">Mínimo de 6 caracteres.</small>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('usuarios.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Credenciais</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/usuarios/edit.blade.php ENDPATH**/ ?>