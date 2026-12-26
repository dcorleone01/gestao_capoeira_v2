

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Ficha de Inscrição</h1>
        <p>Você está se inscrevendo no evento: <strong><?php echo e($competicao->nome); ?></strong></p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box" style="background-color: #ef4444; color: #fff; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <form action="<?php echo e(route('competicoes.salvar_inscricao', $competicao->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-grid">
                <!-- Informações Automáticas do Usuário Logado -->
                <div class="form-group col-6">
                    <label>Nome Completo do Atleta</label>
                    <input type="text" class="form-control" value="<?php echo e(auth()->user()->name); ?>" disabled style="background: #334155; color: #94a3b8;">
                </div>

                <div class="form-group col-6">
                    <label>E-mail de Contato</label>
                    <input type="text" class="form-control" value="<?php echo e(auth()->user()->email); ?>" disabled style="background: #334155; color: #94a3b8;">
                </div>

                <!-- Dados Técnicos da Capoeira -->
                <div class="form-group col-4">
                    <label for="apelido_capoeira">Apelido na Capoeira</label>
                    <input type="text" name="apelido_capoeira" id="apelido_capoeira" class="form-control" placeholder="Ex: Relâmpago, Meia-Lua" value="<?php echo e(old('apelido_capoeira')); ?>">
                </div>

                <div class="form-group col-4">
                    <label for="graduacao_atual">Graduação / Corda Atual <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="graduacao_atual" id="graduacao_atual" class="form-control" placeholder="Ex: Corda Amarela, Graduado, Monitor" value="<?php echo e(old('graduacao_atual')); ?>" required>
                </div>

                <div class="form-group col-4">
                    <label for="academia_filial">Grupo / Associação / Academia</label>
                    <input type="text" name="academia_filial" id="academia_filial" class="form-control" placeholder="Ex: Grupo Capoeirando - Matriz" value="<?php echo e(old('academia_filial')); ?>">
                </div>

                <!-- Categoria Pretendida -->
                <div class="form-group col-12">
                    <label for="categoria_inscrita">Selecione a Categoria de Disputa <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="categoria_inscrita" id="categoria_inscrita" class="form-control" placeholder="Ex: Categoria Adulto Masculino (Até Corda Verde) ou Geral Infanto-Juvenil" value="<?php echo e(old('categoria_inscrita') ?? $competicao->categoria_peso_idade); ?>" required>
                    <small style="color: #94a3b8; display: block; margin-top: 4px;">Confirme a categoria exata descrita nas regras do campeonato.</small>
                </div>
            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: flex-end;">
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-secondary" style="background: #475569;">Voltar ao Painel</a>
                <button type="submit" class="btn btn-primary" style="background-color: #10b981; border-color: #10b981;">Confirmar Minha Inscrição</button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/competicoes/inscrever.blade.php ENDPATH**/ ?>