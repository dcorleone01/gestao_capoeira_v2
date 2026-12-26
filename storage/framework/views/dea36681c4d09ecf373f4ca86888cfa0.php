<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1>Corpo de Árbitros</h1>
            <p>Gerencie os árbitros cadastrados em tabela própria com acesso exclusivo ao Portal de Arbitragem.</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="<?php echo e(route('arbitro.login')); ?>" target="_blank" class="btn btn-secondary" title="Abrir Portal de Login do Árbitro">
                <i class="fas fa-external-link-alt"></i> Login dos Árbitros
            </a>
            <a href="<?php echo e(route('arbitros.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Novo Árbitro
            </a>
        </div>
    </div>

    <?php if(session('status')): ?>
        <div style="background-color: #064e3b; color: #34d399; padding: 14px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; border: 1px solid #047857;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i>
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div style="background-color: #7f1d1d; color: #fca5a5; padding: 14px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; border: 1px solid #b91c1c;">
            <i class="fas fa-exclamation-triangle" style="margin-right: 6px;"></i>
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="form-section" style="padding: 12px; overflow-x: auto;">
        <?php if($arbitros->isEmpty()): ?>
            <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                <i class="fas fa-gavel" style="font-size: 40px; margin-bottom: 16px; display: block;"></i>
                Nenhum árbitro cadastrado até o momento.
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted);">
                        <th style="padding: 16px 12px; font-weight: 600;">Nome</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Apelido</th>
                        <th style="padding: 16px 12px; font-weight: 600;">E-mail (Login)</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Graduação</th>
                        <th style="padding: 16px 12px; font-weight: 600;">Status</th>
                        <th style="padding: 16px 12px; font-weight: 600; text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $arbitros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $arbitro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.backgroundColor='#24334c'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 14px 12px; font-weight: 500;"><?php echo e($arbitro->nome); ?></td>
                            <td style="padding: 14px 12px; color: #fbbf24; font-weight: 500;"><?php echo e($arbitro->apelido ?? '-'); ?></td>
                            <td style="padding: 14px 12px; color: var(--text-muted);"><?php echo e($arbitro->email); ?></td>
                            <td style="padding: 14px 12px;">
                                <?php if($arbitro->graduacao): ?>
                                    <span style="background-color: #7c2d12; color: #fde68a; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                        <?php echo e($arbitro->graduacao); ?>

                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--text-muted);">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 14px 12px;">
                                <?php if($arbitro->ativo): ?>
                                    <span style="background-color: #064e3b; color: #34d399; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Ativo</span>
                                <?php else: ?>
                                    <span style="background-color: #7f1d1d; color: #fca5a5; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Inativo</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 14px 12px; text-align: center;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <a href="<?php echo e(route('arbitros.show', $arbitro->id)); ?>" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" title="Visualizar Ficha">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('arbitros.edit', $arbitro->id)); ?>" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #d97706; color: white;" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('arbitros.destroy', $arbitro->id)); ?>" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este árbitro? Ele perderá o acesso ao Portal de Arbitragem.');" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #dc2626; color: white;" title="Excluir Árbitro">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/arbitros/index.blade.php ENDPATH**/ ?>