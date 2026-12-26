<?php $__env->startSection('content'); ?>
    <!-- Bloco de Alertas de Inscrições Abertas -->
    <?php if(isset($competicoesAbertas) && $competicoesAbertas->count() > 0): ?>
        <div style="margin-bottom: 24px;">
            <?php $__currentLoopData = $competicoesAbertas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-app) 100%); border: 1px solid var(--primary); border-radius: 12px; padding: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.15);">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="background: rgba(234, 179, 8, 0.15); color: var(--primary); width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div>
                            <span style="background: var(--primary); color: #000; font-size: 0.7rem; font-weight: bold; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;">Inscrições Abertas</span>
                            <h3 style="color: var(--text-main); margin: 6px 0 2px 0; font-size: 1.2rem; font-weight: 600;"><?php echo e($comp->nome); ?></h3>
                            <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">
                                <i class="far fa-calendar-alt"></i> Data do Evento: <?php echo e(\Carbon\Carbon::parse($comp->data_evento)->format('d/m/Y')); ?> 
                                <span style="margin: 0 8px; color: var(--border-color);">|</span> 
                                <i class="fas fa-map-marker-alt"></i> <?php echo e($comp->local); ?>

                            </p>
                        </div>
                    </div>
                    <div>
                        <a href="<?php echo e(route('competicoes.inscrever', $comp->id)); ?>" class="btn btn-primary" style="padding: 10px 20px; font-weight: bold; display: flex; align-items: center; gap: 8px; text-decoration: none;">
                            <i class="fas fa-user-plus"></i> Inscrever-se Agora
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="welcome-section" style="margin-bottom: 32px;">
        <h1 style="color: var(--text-main); font-size: 28px; font-weight: 700; margin-bottom: 4px;">Bem-vindo ao Painel</h1>
        <p style="color: var(--text-muted); font-size: 15px;">Resumo em tempo real da sua escola de capoeira.</p>
    </div>

    <?php if($usuario->nivel === 'aluno'): ?>
        <div style="margin-bottom: 24px;">
            <div style="background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-app) 100%); border: 1px solid <?php echo e($totalFaltas >= 5 ? 'var(--danger)' : 'var(--success)'); ?>; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.15);">
                
                <div style="background: <?php echo e($totalFaltas >= 5 ? 'rgba(239, 68, 68, 0.1)' : 'rgba(16, 185, 129, 0.1)'); ?>; color: <?php echo e($totalFaltas >= 5 ? 'var(--danger)' : 'var(--success)'); ?>; width: 54px; height: 54px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                    <i class="<?php echo e($totalFaltas >= 5 ? 'fas fa-calendar-times' : 'fas fa-calendar-check'); ?>"></i>
                </div>
                
                <div>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em;">Meu Controle de Frequência</p>
                    <h3 style="color: var(--text-main); margin: 4px 0; font-size: 1.6rem; font-weight: 700;">
                        <?php echo e($totalFaltas); ?> <?php echo e($totalFaltas == 1 ? 'Falta' : 'Faltas'); ?>

                    </h3>
                    
                    <?php if($totalFaltas >= 5): ?>
                        <span style="color: var(--danger); font-size: 0.8rem; font-weight: 500;">
                            <i class="fas fa-exclamation-circle"></i> Atenção: Seu número de faltas está alto. Evite perder a graduação!
                        </span>
                    <?php else: ?>
                        <span style="color: var(--success); font-size: 0.8rem; font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Presença excelente! Continue firme nos treinos.
                        </span>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    <?php endif; ?>

    <div class="grid-stats">
        <div class="card-stat">
            <div class="info">
                <h3>Alunos Matriculados</h3>
                <p><?php echo e($dadosGerais['totalAlunos']); ?></p>
            </div>
            <div class="icon-box icon-blue"><i class="fas fa-user-graduate"></i></div>
        </div>

        <?php if($usuario->nivel === 'admin'): ?>
            <div class="card-stat">
                <div class="info">
                    <h3>Professores / Mestres</h3>
                    <p><?php echo e($dadosGerais['totalMestres']); ?></p>
                </div>
                <div class="icon-box icon-amber"><i class="fas fa-user-tie"></i></div>
            </div>
        <?php endif; ?>

        <div class="card-stat">
            <div class="info">
                <h3>Trocas de Corda (Mês)</h3>
                <p><?php echo e($dadosGerais['proximasGraduacoes']); ?></p>
            </div>
            <div class="icon-box icon-green"><i class="fas fa-award"></i></div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\code\gestao_capoeira\resources\views/dashboard.blade.php ENDPATH**/ ?>