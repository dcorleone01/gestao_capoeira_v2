

<?php $__env->startSection('content'); ?>
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Perfil do Usuário: <?php echo e($usuario->name); ?></h1>
            <p>Informações de auditoria interna do sistema.</p>
        </div>
        <a href="<?php echo e(route('usuarios.edit', $usuario->id)); ?>" class="btn btn-primary"><i class="fas fa-edit"></i> Editar Credenciais</a>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-user-shield"></i> Dados de Acesso</div>
        <div class="form-grid">
            <div class="form-group col-6"><label>Nome Completo do Usuário</label><div class="form-control" style="background: #1e293b;"><?php echo e($usuario->name); ?></div></div>
            <div class="form-group col-6"><label>E-mail de Login</label><div class="form-control" style="background: #1e293b; color: #38bdf8;"><?php echo e($usuario->email); ?></div></div>
            <div class="form-group col-6"><label>Data de Criação da Conta</label><div class="form-control" style="background: #1e293b;"><?php echo e($usuario->created_at->format('d/m/Y H:i:s')); ?></div></div>
            <div class="form-group col-6"><label>Última Atualização de Dados</label><div class="form-control" style="background: #1e293b;"><?php echo e($usuario->updated_at->format('d/m/Y H:i:s')); ?></div></div>
        </div>
    </div>

    <div class="form-actions">
        <a href="<?php echo e(route('usuarios.index')); ?>" class="btn btn-secondary">Voltar para Listagem</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/usuarios/show.blade.php ENDPATH**/ ?>