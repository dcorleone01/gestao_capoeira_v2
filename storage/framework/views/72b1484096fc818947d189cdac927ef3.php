<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Ficha do Árbitro: <?php echo e($arbitro->nome); ?></h1>
            <p>Cadastro independente com acesso restrito ao Portal de Arbitragem.</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="<?php echo e(route('arbitros.edit', $arbitro->id)); ?>" class="btn btn-primary"><i class="fas fa-edit"></i> Editar Dados</a>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-user-shield"></i> Dados de Identificação</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>Nome Completo</label><div class="form-control" style="background: #1e293b;"><?php echo e($arbitro->nome); ?></div></div>
            <div class="form-group col-3"><label>Apelido na Capoeira</label><div class="form-control" style="background: #1e293b; color: #fbbf24;"><?php echo e($arbitro->apelido ?? 'Não Informado'); ?></div></div>
            <div class="form-group col-3"><label>Status</label><div class="form-control" style="background: #1e293b;"><?php echo e($arbitro->ativo ? 'Ativo' : 'Inativo'); ?></div></div>
            <div class="form-group col-4"><label>CPF</label><div class="form-control" style="background: #1e293b;"><?php echo e($arbitro->cpf ?? 'Não Informado'); ?></div></div>
            <div class="form-group col-4"><label>Celular</label><div class="form-control" style="background: #1e293b;"><?php echo e($arbitro->celular ?? 'Não Informado'); ?></div></div>
            <div class="form-group col-4"><label>Graduação</label><div class="form-control" style="background: #1e293b; color: #fde68a;"><?php echo e($arbitro->graduacao ?? 'Não Informada'); ?></div></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-key"></i> Acesso ao Portal de Arbitragem</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>E-mail (Login Próprio)</label><div class="form-control" style="background: #1e293b;"><?php echo e($arbitro->email); ?></div></div>
            <div class="form-group col-6"><label>Entidade / CTS de Origem</label><div class="form-control" style="background: #1e293b;"><?php echo e($arbitro->unidade_origem ?? 'Não Informada'); ?></div></div>
            <div class="form-group col-12"><label>Observações</label><div class="form-control" style="background: #1e293b; min-height: 60px;"><?php echo e($arbitro->observacoes ?? 'Nenhuma observação registrada.'); ?></div></div>
        </div>
    </div>

    <div class="form-actions">
        <a href="<?php echo e(route('arbitros.index')); ?>" class="btn btn-secondary">Voltar para Listagem</a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/arbitros/show.blade.php ENDPATH**/ ?>