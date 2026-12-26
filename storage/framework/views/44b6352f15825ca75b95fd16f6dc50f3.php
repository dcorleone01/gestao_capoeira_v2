

<?php $__env->startSection('content'); ?>
    <div class="page-header" style="margin-bottom: 32px;">
        <h1>Súmula de Arbitragem</h1>
        <p>Avaliação oficial baseada nos quesitos do regulamento (Harmonia, Técnica e Volume de Jogo).</p>
    </div>

    <?php if(session('success')): ?>
        <div style="background: #065f46; color: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(isset($confronto)): ?>
        <div class="card-jogo" style="background: #0f172a; margin-bottom: 40px; border: 1px solid #334155; padding: 20px; border-radius: 12px; color: #fff;">
            <h3 style="color: #fbbf24; margin-bottom: 20px;">Confronto #<?php echo e($confronto->id); ?> - Categoria: <?php echo e($confronto->categoria->nome ?? 'Geral'); ?> (Fase: <?php echo e($confronto->fase); ?>)</h3>
            
            <form action="<?php echo e(route('competicoes.arbitragem.store', $confronto->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div style="display: flex; justify-content: space-around; align-items: center; text-align: center; margin-bottom: 24px;">
                    <!-- ATLETA 1 (Definido pelo Sorteio) -->
                    <div style="background: #1e293b; border: 2px solid #3b82f6; border-radius: 16px; padding: 20px; width: 40%;">
                        <h4 style="color: #60a5fa; margin: 0;"><?php echo e($confronto->atleta1->nome ?? 'Atleta C1'); ?></h4>
                        <small style="color: #94a3b8;">CTS: <?php echo e($confronto->atleta1->cts_origem ?? '-'); ?></small>
                    </div>

                    <div style="font-size: 24px; font-weight: bold; color: #fbbf24;">VS</div>

                    <!-- ATLETA 2 (Definido pelo Sorteio) -->
                    <div style="background: #1e293b; border: 2px solid #ef4444; border-radius: 16px; padding: 20px; width: 40%;">
                        <h4 style="color: #f87171; margin: 0;"><?php echo e($confronto->atleta2->nome ?? 'Atleta C2'); ?></h4>
                        <small style="color: #94a3b8;">CTS: <?php echo e($confronto->atleta2->cts_origem ?? '-'); ?></small>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #fbbf24;">Selecione a Volta (Art. 25 do Regulamento):</label>
                    <select name="volta" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
                        <option value="1">1ª Volta (Toque Regulamentar)</option>
                        <option value="2">2ª Volta (Segundo Toque / Benguela ou Iúna)</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Harmonia (0 a 10):</label>
                        <input type="number" step="0.1" min="0" max="10" name="harmonia" placeholder="Ex: 8.5" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
                        <small style="color: #64748b;">Sincronismo, canto e instrumentos (Art. 28)</small>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Técnica (0 a 10):</label>
                        <input type="number" step="0.1" min="0" max="10" name="tecnica" placeholder="Ex: 9.0" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
                        <small style="color: #64748b;">Perfeição e execução de movimentos</small>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Volume de Jogo (0 a 10):</label>
                        <input type="number" step="0.1" min="0" max="10" name="volume_jogo" placeholder="Ex: 8.0" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
                        <small style="color: #64748b;">Ataque, defesa e objetividade</small>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Observações / Ocorrências do Árbitro:</label>
                    <textarea name="observacoes" placeholder="Registre advertências ou notas de comportamento se necessário..." class="form-control" style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px; height: 80px;"></textarea>
                </div>
                
                <button type="submit" style="background: #2563eb; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;">
                    Salvar Súmula da Volta
                </button>
            </form>
        </div>

        
        <div style="background: #1e293b; padding: 20px; border-radius: 12px; color: #fff;">
            <h3 style="color: #fbbf24; margin-top: 0;">Súmulas Registradas</h3>
            <?php if(isset($sumulas) && $sumulas->isEmpty()): ?>
                <p style="color: #94a3b8;">Nenhuma súmula lançada para este confronto ainda.</p>
            <?php else: ?>
                <ul style="list-style: none; padding: 0;">
                    <?php $__currentLoopData = $sumulas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li style="background: #0f172a; padding: 12px; margin-bottom: 8px; border-radius: 6px; border: 1px solid #334155; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong><?php echo e($s->volta); ?>ª Volta</strong> | 
                                Harmonia: <?php echo e($s->harmonia); ?> | 
                                Técnica: <?php echo e($s->tecnica); ?> | 
                                Volume: <?php echo e($s->volume_jogo); ?>

                            </div>
                            <span style="color: #64748b; font-size: 12px;">Árbitro ID: <?php echo e($s->arbitro_id); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div style="background: #1e293b; padding: 20px; border-radius: 12px; text-align: center; color: #94a3b8;">
            <p>Nenhum confronto selecionado ou os dados não foram carregados corretamente.</p>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/competicoes/arbitragem.blade.php ENDPATH**/ ?>