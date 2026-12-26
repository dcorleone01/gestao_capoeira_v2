<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capoeirando! - Login</title>
    
    <!-- Script Anti-Flash para Carregamento de Tema -->
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.remove('light');
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <h1>Capoeirando</h1>
            <p>Entre com suas credenciais para acessar o sistema.</p>

            <?php if($errors->any()): ?>
                <div class="error-box">
                    <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="email">E-mail (Login)</label>
                    <input type="email" value="admin@berimbau.com" id="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="seu@email.com" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 28px;">
                    <label for="password">Senha de Acesso</label>
                    <input value="12345678" type="password" id="password" name="password" class="form-control" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i> Entrar no Sistema
                </button>
            </form>

            <div style="margin-top: 20px; text-align: center; font-size: 13px; border-top: 1px solid var(--border-color); padding-top: 16px;">
                <a href="<?php echo e(route('arbitro.login')); ?>" style="color: var(--primary); text-decoration: none; font-weight: 600;">
                    <i class="fas fa-gavel" style="margin-right: 4px;"></i> É Árbitro? Acesse o Portal de Arbitragem
                </a>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\code\gestao_capoeira\resources\views/auth/login.blade.php ENDPATH**/ ?>