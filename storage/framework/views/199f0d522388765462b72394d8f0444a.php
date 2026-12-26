

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Nova Competição</h1>
        <p>Preencha os dados básicos e defina os regulamentos para abertura das inscrições.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box" style="background-color: #ef4444; color: #fff; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <strong style="display: block; margin-bottom: 4px;"><i class="fas fa-exclamation-triangle"></i> Por favor, corrija os erros abaixo:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <form action="<?php echo e(route('competicoes.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-grid">
                <div class="form-group col-12">
                    <label for="nome">Nome da Competição / Torneio <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="nome" id="nome" class="form-control" placeholder="Ex: I Campeonato de Jogos Técnicos Muzenza 2026" value="<?php echo e(old('nome')); ?>" required>
                </div>

                <div class="form-group col-4">
                    <label for="data_evento">Data de Realização <span style="color: #ef4444;">*</span></label>
                    <input type="date" name="data_evento" id="data_evento" class="form-control" value="<?php echo e(old('data_evento')); ?>" required>
                </div>

                <div class="form-group col-8">
                    <label for="local">Local do Evento (Endereço/Arena) <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="local" id="local" class="form-control" placeholder="Ex: Ginásio Central, Arena de Esportes ou Sede Principal" value="<?php echo e(old('local')); ?>" required>
                </div>

                <div class="form-group col-6">
                    <label for="categoria_peso_idade">Divisão de Categorias (Idade, Peso ou Graduação)</label>
                    <input type="text" name="categoria_peso_idade" id="categoria_peso_idade" class="form-control" placeholder="Ex: Adulto Absoluto, Mirim (7-9 anos), Cordas Azuis" value="<?php echo e(old('categoria_peso_idade')); ?>">
                    <small style="color: #94a3b8; display: block; margin-top: 4px;">Deixe em branco se o evento aceitar todas as categorias.</small>
                </div>

                <div class="form-group col-6">
                    <label for="status">Status Inicial <span style="color: #ef4444;">*</span></label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Inscrições Abertas" <?php echo e(old('status') == 'Inscrições Abertas' ? 'selected' : ''); ?>>Inscrições Abertas</option>
                        <option value="Em Andamento" <?php echo e(old('status') == 'Em Andamento' ? 'selected' : ''); ?>>Em Andamento</option>
                        <option value="Finalizado" <?php echo e(old('status') == 'Finalizado' ? 'selected' : ''); ?>>Finalizado</option>
                    </select>
                </div>

                <div class="form-group col-12">
                    <label for="regras_observacoes">Regulamento, Toques Avaliados e Critérios de Pontuação</label>
                    <textarea name="regras_observacoes" id="regras_observacoes" class="form-control" rows="6" placeholder="Ex: Jogos de 45s. Ritmos: São Bento Grande e Benguela. Critérios de avaliação baseados em: Tradição, Técnica, Volume de Jogo e Respeito ao Toque do Berimbau. Proibido golpes traumáticos intencionais."><?php echo e(old('regras_observacoes')); ?></textarea>
                </div>
            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: flex-end;">
                <a href="<?php echo e(route('competicoes.index')); ?>" class="btn btn-secondary" style="background: #475569;">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Competição</button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/competicoes/create.blade.php ENDPATH**/ ?>