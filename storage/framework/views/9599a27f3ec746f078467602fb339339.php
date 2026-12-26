<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1>Súmula de Confronto #<?php echo e($confronto->id); ?></h1>
            <p>Categoria: <?php echo e($confronto->categoria->nome ?? 'Geral'); ?> | Fase: <?php echo e($confronto->fase); ?></p>
        </div>
        <a href="<?php echo e(route('arbitro.painel')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar à Mesa
        </a>
    </div>

    <?php if(session('success')): ?>
        <div style="background: #065f46; color: #d1fae5; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div class="form-section">
        <div style="display: flex; justify-content: space-around; align-items: center; text-align: center; margin-bottom: 24px; gap: 16px; flex-wrap: wrap;">
            <div style="background: var(--bg-input); border: 2px solid #3b82f6; border-radius: 12px; padding: 20px; flex: 1; min-width: 200px;">
                <h4 style="color: #60a5fa; margin: 0;"><?php echo e($confronto->atleta1->nome ?? 'Atleta C1'); ?></h4>
                <small style="color: var(--text-muted);">CTS: <?php echo e($confronto->atleta1->cts_origem ?? '-'); ?></small>
            </div>
            <div style="font-size: 24px; font-weight: bold; color: var(--primary);">VS</div>
            <div style="background: var(--bg-input); border: 2px solid #ef4444; border-radius: 12px; padding: 20px; flex: 1; min-width: 200px;">
                <h4 style="color: #f87171; margin: 0;"><?php echo e($confronto->atleta2->nome ?? 'Atleta C2'); ?></h4>
                <small style="color: var(--text-muted);">CTS: <?php echo e($confronto->atleta2->cts_origem ?? '-'); ?></small>
            </div>
        </div>

        <form action="<?php echo e(route('arbitro.confronto.sumula.store', $confronto->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-grid">
                <div class="form-group col-12">
                    <label for="volta">Selecione a Volta (Art. 25) *</label>
                    <select id="volta" name="volta" class="form-control" required>
                        <option value="1">1ª Volta (Toque Regulamentar)</option>
                        <option value="2">2ª Volta (Segundo Toque / Benguela ou Iúna)</option>
                    </select>
                </div>

                <div class="form-group col-4">
                    <label for="harmonia">Harmonia (0 a 10) *</label>
                    <input type="number" step="0.1" min="0" max="10" id="harmonia" name="harmonia" class="form-control" required>
                </div>
                <div class="form-group col-4">
                    <label for="tecnica">Técnica (0 a 10) *</label>
                    <input type="number" step="0.1" min="0" max="10" id="tecnica" name="tecnica" class="form-control" required>
                </div>
                <div class="form-group col-4">
                    <label for="volume_jogo">Volume de Jogo (0 a 10) *</label>
                    <input type="number" step="0.1" min="0" max="10" id="volume_jogo" name="volume_jogo" class="form-control" required>
                </div>

                <div class="form-group col-12">
                    <label for="observacoes">Observações / Ocorrências</label>
                    <textarea id="observacoes" name="observacoes" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 16px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Súmula da Volta</button>
            </div>
        </form>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-history"></i> Súmulas Registradas</div>
        <?php if($sumulas->isEmpty()): ?>
            <p style="color: var(--text-muted);">Nenhuma súmula lançada para este confronto ainda.</p>
        <?php else: ?>
            <ul style="list-style: none; padding: 0;">
                <?php $__currentLoopData = $sumulas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li style="background: var(--bg-input); padding: 12px 16px; margin-bottom: 8px; border-radius: 8px; border: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong><?php echo e($s->volta); ?>ª Volta</strong> |
                            Harmonia: <?php echo e($s->harmonia); ?> |
                            Técnica: <?php echo e($s->tecnica); ?> |
                            Volume: <?php echo e($s->volume_jogo); ?>

                        </div>
                        <span style="color: var(--text-muted); font-size: 12px;">Árbitro: <?php echo e($s->arbitro->nome ?? 'ID '.$s->arbitro_id); ?></span>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.arbitro', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/arbitro/confronto.blade.php ENDPATH**/ ?>