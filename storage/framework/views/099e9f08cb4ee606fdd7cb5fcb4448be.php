<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1>Súmula de Arbitragem — <?php echo e($competicao->nome); ?></h1>
            <p><?php echo e(\Carbon\Carbon::parse($competicao->data_evento)->format('d/m/Y')); ?> | <?php echo e($competicao->local); ?></p>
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

    <form action="<?php echo e(route('arbitro.sumula.store', $competicao->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-sliders-h"></i> Dados do Jogo / Volta</div>
            <div class="form-grid">
                <?php if($jogosPendentes->isNotEmpty()): ?>
                    <div class="form-group col-12">
                        <label for="jogo_id">Jogo Pendente (Opcional)</label>
                        <select id="jogo_id" name="jogo_id" class="form-control">
                            <option value="">Selecione um jogo ou preencha manualmente...</option>
                            <?php $__currentLoopData = $jogosPendentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jogo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($jogo->id); ?>" <?php echo e(old('jogo_id') == $jogo->id ? 'selected' : ''); ?>>
                                    Jogo #<?php echo e($jogo->id); ?> — <?php echo e($jogo->fase ?? 'Geral'); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="form-group col-4">
                    <label for="categoria">Categoria *</label>
                    <input type="text" id="categoria" name="categoria" class="form-control" value="<?php echo e(old('categoria', $competicao->categoria_peso_idade ?? 'Absoluto')); ?>" required>
                </div>
                <div class="form-group col-4">
                    <label for="fase">Fase *</label>
                    <select id="fase" name="fase" class="form-control" required>
                        <option value="Classificatória" <?php echo e(old('fase') == 'Classificatória' ? 'selected' : ''); ?>>Classificatória</option>
                        <option value="Quartas de Final" <?php echo e(old('fase') == 'Quartas de Final' ? 'selected' : ''); ?>>Quartas de Final</option>
                        <option value="Semifinal" <?php echo e(old('fase') == 'Semifinal' ? 'selected' : ''); ?>>Semifinal</option>
                        <option value="Final" <?php echo e(old('fase') == 'Final' ? 'selected' : ''); ?>>Final</option>
                    </select>
                </div>
                <div class="form-group col-4">
                    <label for="volta">Volta *</label>
                    <input type="text" id="volta" name="volta" class="form-control" value="<?php echo e(old('volta', '1ª Volta')); ?>" placeholder="Ex: 1ª Volta" required>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            <!-- Competidor 1 -->
            <div class="form-section" style="border-top: 3px solid #3b82f6;">
                <div class="section-title" style="color: #60a5fa;"><i class="fas fa-user"></i> Capoeirista 1</div>
                <div class="form-grid">
                    <div class="form-group col-12">
                        <label for="c1_id">Competidor 1 *</label>
                        <?php if($competidores->isNotEmpty()): ?>
                            <select id="c1_id" name="c1_id" class="form-control" required>
                                <option value="">Selecione...</option>
                                <?php $__currentLoopData = $competidores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($comp->user_id); ?>" <?php echo e(old('c1_id') == $comp->user_id ? 'selected' : ''); ?>>
                                        <?php echo e($comp->apelido_capoeira ?? ($comp->usuario->name ?? 'Atleta #'.$comp->user_id)); ?> (<?php echo e($comp->categoria_inscrita); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        <?php else: ?>
                            <input type="number" id="c1_id" name="c1_id" class="form-control" value="<?php echo e(old('c1_id')); ?>" placeholder="ID do Atleta 1" min="1" required>
                        <?php endif; ?>
                    </div>
                    <div class="form-group col-4">
                        <label for="c1_tecnica">Técnica (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c1_tecnica" name="c1_tecnica" class="form-control" value="<?php echo e(old('c1_tecnica')); ?>">
                    </div>
                    <div class="form-group col-4">
                        <label for="c1_ritmo">Ritmo (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c1_ritmo" name="c1_ritmo" class="form-control" value="<?php echo e(old('c1_ritmo')); ?>">
                    </div>
                    <div class="form-group col-4">
                        <label for="c1_uniforme">Uniforme (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c1_uniforme" name="c1_uniforme" class="form-control" value="<?php echo e(old('c1_uniforme')); ?>">
                    </div>
                    <div class="form-group col-12">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="wo_c1" value="1" <?php echo e(old('wo_c1') ? 'checked' : ''); ?>> Registrar W.O. para Capoeirista 1
                        </label>
                    </div>
                </div>
            </div>

            <!-- Competidor 2 -->
            <div class="form-section" style="border-top: 3px solid #ef4444;">
                <div class="section-title" style="color: #f87171;"><i class="fas fa-user"></i> Capoeirista 2</div>
                <div class="form-grid">
                    <div class="form-group col-12">
                        <label for="c2_id">Competidor 2 *</label>
                        <?php if($competidores->isNotEmpty()): ?>
                            <select id="c2_id" name="c2_id" class="form-control" required>
                                <option value="">Selecione...</option>
                                <?php $__currentLoopData = $competidores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($comp->user_id); ?>" <?php echo e(old('c2_id') == $comp->user_id ? 'selected' : ''); ?>>
                                        <?php echo e($comp->apelido_capoeira ?? ($comp->usuario->name ?? 'Atleta #'.$comp->user_id)); ?> (<?php echo e($comp->categoria_inscrita); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        <?php else: ?>
                            <input type="number" id="c2_id" name="c2_id" class="form-control" value="<?php echo e(old('c2_id')); ?>" placeholder="ID do Atleta 2" min="1" required>
                        <?php endif; ?>
                    </div>
                    <div class="form-group col-4">
                        <label for="c2_tecnica">Técnica (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c2_tecnica" name="c2_tecnica" class="form-control" value="<?php echo e(old('c2_tecnica')); ?>">
                    </div>
                    <div class="form-group col-4">
                        <label for="c2_ritmo">Ritmo (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c2_ritmo" name="c2_ritmo" class="form-control" value="<?php echo e(old('c2_ritmo')); ?>">
                    </div>
                    <div class="form-group col-4">
                        <label for="c2_uniforme">Uniforme (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c2_uniforme" name="c2_uniforme" class="form-control" value="<?php echo e(old('c2_uniforme')); ?>">
                    </div>
                    <div class="form-group col-12">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="wo_c2" value="1" <?php echo e(old('wo_c2') ? 'checked' : ''); ?>> Registrar W.O. para Capoeirista 2
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="form-group">
                <label for="observacoes_arbitro">Observações / Ocorrências do Árbitro</label>
                <textarea id="observacoes_arbitro" name="observacoes_arbitro" class="form-control" rows="3" placeholder="Registre advertências ou observações relevantes..."><?php echo e(old('observacoes_arbitro')); ?></textarea>
            </div>
            <div class="form-actions" style="margin-top: 16px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Súmula</button>
            </div>
        </div>
    </form>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-history"></i> Súmulas Registradas nesta Competição</div>
        <?php if($sumulas->isEmpty()): ?>
            <p style="color: var(--text-muted);">Nenhuma súmula registrada ainda.</p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted); text-align: left;">
                        <th style="padding: 10px;">Fase / Volta</th>
                        <th style="padding: 10px;">Categoria</th>
                        <th style="padding: 10px;">Média C1</th>
                        <th style="padding: 10px;">Média C2</th>
                        <th style="padding: 10px;">Árbitro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $sumulas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sumula): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 10px;"><?php echo e($sumula->fase); ?> — <?php echo e($sumula->volta); ?></td>
                            <td style="padding: 10px;"><?php echo e($sumula->categoria); ?></td>
                            <td style="padding: 10px; color: #60a5fa; font-weight: 600;"><?php echo e(number_format($sumula->c1_media, 2)); ?></td>
                            <td style="padding: 10px; color: #f87171; font-weight: 600;"><?php echo e(number_format($sumula->c2_media, 2)); ?></td>
                            <td style="padding: 10px; color: var(--text-muted);"><?php echo e($sumula->arbitro->nome ?? 'Sistema'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.arbitro', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/arbitro/competicao.blade.php ENDPATH**/ ?>