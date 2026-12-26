

<?php $__env->startSection('content'); ?>
    <div style="max-width: 800px; margin: 0 auto; padding: 20px;">
        
        <div class="page-header" style="margin-bottom: 32px;">
            <h1>Painel de Arbitragem</h1>
            <p style="color: #94a3b8;">Selecione uma competição ou confronto para lançar as súmulas.</p>
        </div>

        <?php if(session('success')): ?>
            <div style="background: #065f46; color: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <?php if(isset($competicoes) && $competicoes->isEmpty()): ?>
            <div style="background: #0f172a; padding: 30px; border-radius: 12px; text-align: center; color: #94a3b8; border: 1px solid #334155;">
                <p>Nenhuma competição disponível para arbitragem no momento.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <?php $__currentLoopData = $competicoes ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $competicao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="background: #0f172a; border: 1px solid #334155; padding: 20px; border-radius: 12px; color: #fff; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="color: #fbbf24; margin: 0 0 6px 0;"><?php echo e($competicao->nome); ?></h4>
                            <p style="color: #94a3b8; margin: 0; font-size: 14px;">
                                <strong>Data:</strong> <?php echo e(\Carbon\Carbon::parse($competicao->data_evento)->format('d/m/Y')); ?> | <strong>Status:</strong> <?php echo e($competicao->status); ?>

                            </p>
                        </div>
                        
                        
                        <a href="<?php echo e(route('competicoes.arbitragem', $competicao->id)); ?>" style="background: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px;">
                            Arbitrar
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/competicoes/arbitragem_list.blade.php ENDPATH**/ ?>