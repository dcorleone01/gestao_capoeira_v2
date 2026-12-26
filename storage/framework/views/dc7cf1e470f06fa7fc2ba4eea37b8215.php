<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Editar Árbitro: <?php echo e($arbitro->nome); ?></h1>
        <p>Atualize os dados cadastrais e as credenciais exclusivas do árbitro.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('arbitros.update', $arbitro->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-gavel"></i> 1. Dados do Árbitro</div>
            <div class="form-grid">
                <div class="form-group col-6">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" id="nome" name="nome" class="form-control" value="<?php echo e(old('nome', $arbitro->nome)); ?>" required>
                </div>
                <div class="form-group col-3">
                    <label for="apelido">Apelido na Capoeira</label>
                    <input type="text" id="apelido" name="apelido" class="form-control" value="<?php echo e(old('apelido', $arbitro->apelido)); ?>">
                </div>
                <div class="form-group col-3">
                    <label for="graduacao">Titulação / Graduação</label>
                    <select id="graduacao" name="graduacao" class="form-control">
                        <option value="">Selecione...</option>
                        <?php $__currentLoopData = ['Mestre', 'Contramestre', 'Professor', 'Instrutor', 'Monitor']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($grad); ?>" <?php echo e(old('graduacao', $arbitro->graduacao) == $grad ? 'selected' : ''); ?>><?php echo e($grad); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="form-group col-4">
                    <label for="cpf">CPF</label>
                    <input type="text" id="cpf" name="cpf" class="form-control" value="<?php echo e(old('cpf', $arbitro->cpf)); ?>">
                </div>
                <div class="form-group col-4">
                    <label for="celular">Celular</label>
                    <input type="text" id="celular" name="celular" class="form-control" value="<?php echo e(old('celular', $arbitro->celular)); ?>">
                </div>
                <div class="form-group col-4">
                    <label for="unidade_origem">Entidade / CTS de Origem</label>
                    <input type="text" id="unidade_origem" name="unidade_origem" class="form-control" value="<?php echo e(old('unidade_origem', $arbitro->unidade_origem)); ?>">
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-key"></i> 2. Credenciais de Login (Portal de Arbitragem)</div>
            <div class="form-grid">
                <div class="form-group col-8">
                    <label for="email">E-mail de Login *</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo e(old('email', $arbitro->email)); ?>" required>
                </div>
                <div class="form-group col-4">
                    <label for="ativo">Status da Conta *</label>
                    <select id="ativo" name="ativo" class="form-control" required>
                        <option value="1" <?php echo e(old('ativo', $arbitro->ativo ? '1' : '0') == '1' ? 'selected' : ''); ?>>Ativo</option>
                        <option value="0" <?php echo e(old('ativo', $arbitro->ativo ? '1' : '0') == '0' ? 'selected' : ''); ?>>Inativo</option>
                    </select>
                </div>

                <div class="form-group col-6">
                    <label for="password">Nova Senha (deixe em branco para manter)</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo de 6 caracteres">
                </div>
                <div class="form-group col-6">
                    <label for="password_confirmation">Confirmar Nova Senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repita a nova senha">
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-clipboard-list"></i> 3. Observações</div>
            <div class="form-grid">
                <div class="form-group col-12">
                    <label for="observacoes">Notas / Experiência em Arbitragem</label>
                    <textarea id="observacoes" name="observacoes" class="form-control" rows="3"><?php echo e(old('observacoes', $arbitro->observacoes)); ?></textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('arbitros.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Alterações</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/arbitros/edit.blade.php ENDPATH**/ ?>