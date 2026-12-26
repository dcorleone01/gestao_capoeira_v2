<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Cadastrar Árbitro</h1>
        <p>Cadastre um árbitro na tabela própria com credenciais exclusivas para o Portal de Arbitragem (sem acesso ao sistema administrativo).</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('arbitros.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-gavel"></i> 1. Dados do Árbitro</div>
            <div class="form-grid">
                <div class="form-group col-6">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" id="nome" name="nome" class="form-control" value="<?php echo e(old('nome')); ?>" required>
                </div>
                <div class="form-group col-3">
                    <label for="apelido">Apelido na Capoeira</label>
                    <input type="text" id="apelido" name="apelido" class="form-control" value="<?php echo e(old('apelido')); ?>">
                </div>
                <div class="form-group col-3">
                    <label for="graduacao">Titulação / Graduação</label>
                    <select id="graduacao" name="graduacao" class="form-control">
                        <option value="">Selecione...</option>
                        <option value="Mestre" <?php echo e(old('graduacao') == 'Mestre' ? 'selected' : ''); ?>>Mestre</option>
                        <option value="Contramestre" <?php echo e(old('graduacao') == 'Contramestre' ? 'selected' : ''); ?>>Contramestre</option>
                        <option value="Professor" <?php echo e(old('graduacao') == 'Professor' ? 'selected' : ''); ?>>Professor(a)</option>
                        <option value="Instrutor" <?php echo e(old('graduacao') == 'Instrutor' ? 'selected' : ''); ?>>Instrutor(a)</option>
                        <option value="Monitor" <?php echo e(old('graduacao') == 'Monitor' ? 'selected' : ''); ?>>Monitor(a)</option>
                    </select>
                </div>

                <div class="form-group col-4">
                    <label for="cpf">CPF</label>
                    <input type="text" id="cpf" name="cpf" class="form-control" placeholder="000.000.000-00" value="<?php echo e(old('cpf')); ?>">
                </div>
                <div class="form-group col-4">
                    <label for="celular">Celular</label>
                    <input type="text" id="celular" name="celular" class="form-control" placeholder="(00) 00000-0000" value="<?php echo e(old('celular')); ?>">
                </div>
                <div class="form-group col-4">
                    <label for="unidade_origem">Entidade / CTS de Origem</label>
                    <input type="text" id="unidade_origem" name="unidade_origem" class="form-control" placeholder="Ex: Matriz / Grupo" value="<?php echo e(old('unidade_origem')); ?>">
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-key"></i> 2. Credenciais Próprias de Login (Portal de Arbitragem)</div>
            <div class="form-grid">
                <div class="form-group col-8">
                    <label for="email">E-mail de Login do Árbitro *</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="arbitro@capoeirando.com" value="<?php echo e(old('email')); ?>" required>
                </div>
                <div class="form-group col-4">
                    <label for="ativo">Status da Conta *</label>
                    <select id="ativo" name="ativo" class="form-control" required>
                        <option value="1" <?php echo e(old('ativo', '1') == '1' ? 'selected' : ''); ?>>Ativo</option>
                        <option value="0" <?php echo e(old('ativo') == '0' ? 'selected' : ''); ?>>Inativo</option>
                    </select>
                </div>

                <div class="form-group col-6">
                    <label for="password">Senha de Acesso *</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo de 6 caracteres" required>
                </div>
                <div class="form-group col-6">
                    <label for="password_confirmation">Confirmar Senha *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repita a senha" required>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-clipboard-list"></i> 3. Observações</div>
            <div class="form-grid">
                <div class="form-group col-12">
                    <label for="observacoes">Notas / Experiência em Arbitragem</label>
                    <textarea id="observacoes" name="observacoes" class="form-control" rows="3" placeholder="Informações sobre atuação como árbitro..."><?php echo e(old('observacoes')); ?></textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('arbitros.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cadastrar Árbitro</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/arbitros/create.blade.php ENDPATH**/ ?>