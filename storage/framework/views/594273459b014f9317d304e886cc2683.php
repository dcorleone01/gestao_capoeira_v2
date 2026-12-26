

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Editar Cadastro: <?php echo e($aluno->nome); ?></h1>
        <p>Modifique as informações necessárias abaixo e salve as alterações no sistema CAPOEIRANDO.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('alunos.update', $aluno->id)); ?>" method="POST">
        <?php echo csrf_field(); ?> 
        <?php echo method_field('PUT'); ?> 

        <div class="form-section">
            <div class="section-title"><i class="fas fa-id-card"></i> 1. Identificação Individual</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Nome Completo *</label><input type="text" name="nome" class="form-control" value="<?php echo e($aluno->nome); ?>" required></div>
                <div class="form-group col-3"><label>Apelido na Capoeira</label><input type="text" name="apelido" class="form-control" value="<?php echo e($aluno->apelido); ?>"></div>
                <div class="form-group col-3"><label>Data de Nascimento *</label><input type="date" name="nascimento" class="form-control" value="<?php echo e($aluno->nascimento); ?>" required></div>
                
                <div class="form-group col-4"><label>CPF</label><input type="text" name="cpf" class="form-control" value="<?php echo e($aluno->cpf); ?>"></div>
                <div class="form-group col-4"><label>RG</label><input type="text" name="rg" class="form-control" value="<?php echo e($aluno->rg); ?>"></div>
                <div class="form-group col-4">
                    <label>Gênero / Sexo *</label>
                    <select name="sexo" class="form-control" required>
                        <option value="M" <?php echo e($aluno->sexo == 'M' ? 'selected' : ''); ?>>Masculino</option>
                        <option value="F" <?php echo e($aluno->sexo == 'F' ? 'selected' : ''); ?>>Feminino</option>
                        <option value="O" <?php echo e($aluno->sexo == 'O' ? 'selected' : ''); ?>>Outro</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-map-marker-alt"></i> 2. Contato e Endereço</div>
            <div class="form-grid">
                <div class="form-group col-4"><label>Celular *</label><input type="text" name="celular" class="form-control" value="<?php echo e($aluno->celular); ?>" required></div>
                <div class="form-group col-8"><label>E-mail</label><input type="email" name="email" class="form-control" value="<?php echo e($aluno->email); ?>"></div>
                <div class="form-group col-6"><label>Nome da Mãe *</label><input type="text" name="mae" class="form-control" value="<?php echo e($aluno->mae); ?>" required></div>
                <div class="form-group col-6"><label>Nome do Pai</label><input type="text" name="pai" class="form-control" value="<?php echo e($aluno->pai); ?>"></div>
                <div class="form-group col-8"><label>Endereço *</label><input type="text" name="endereco" class="form-control" value="<?php echo e($aluno->endereco); ?>" required></div>
                <div class="form-group col-4"><label>Cidade *</label><input type="text" name="cidade" class="form-control" value="<?php echo e($aluno->cidade); ?>" required></div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-award"></i> 3. Dados Técnicos e Situação</div>
            <div class="form-grid">
                <div class="form-group col-5">
                    <label>Graduação Atual (Corda) *</label>
                    <select name="graduacao" class="form-control" required>
                        <option value="Crua" <?php echo e($aluno->graduacao == 'Crua' ? 'selected' : ''); ?>>Crua / Iniciante</option>
                        <option value="Amarela" <?php echo e($aluno->graduacao == 'Amarela' ? 'selected' : ''); ?>>Amarela</option>
                        <option value="Laranja" <?php echo e($aluno->graduacao == 'Laranja' ? 'selected' : ''); ?>>Laranja</option>
                        <option value="Verde" <?php echo e($aluno->graduacao == 'Verde' ? 'selected' : ''); ?>>Verde</option>
                        <option value="Azul" <?php echo e($aluno->graduacao == 'Azul' ? 'selected' : ''); ?>>Azul</option>
                    </select>
                </div>
                <div class="form-group col-4"><label>Local de Treino / Filial *</label><input type="text" name="local" class="form-control" value="<?php echo e($aluno->local); ?>" required></div>
                
                <div class="form-group col-3">
                    <label>Status do Aluno *</label>
                    <select name="status" class="form-control" required>
                        <option value="1" <?php echo e($aluno->status == '1' ? 'selected' : ''); ?>>Ativo</option>
                        <option value="0" <?php echo e($aluno->status == '0' ? 'selected' : ''); ?>>Inativo</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-heartbeat"></i> 4. Saúde e Contatos de Emergência</div>
            <div class="form-grid">
                <div class="form-group col-6"><label>Contato de Emergência (Telefone) *</label><input type="text" name="telefone_emergencia" class="form-control" value="<?php echo e($aluno->telefone_emergencia); ?>" required></div>
                <div class="form-group col-6"><label>Falar com (Nome / Parentesco) *</label><input type="text" name="contato_emergencia_nome" class="form-control" value="<?php echo e($aluno->contato_emergencia_nome); ?>" required></div>
                <div class="form-group col-12"><label>Informações de Saúde</label><textarea name="saude" class="form-control"><?php echo e($aluno->saude); ?></textarea></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('alunos.index')); ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Alterações</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/alunos/edit.blade.php ENDPATH**/ ?>