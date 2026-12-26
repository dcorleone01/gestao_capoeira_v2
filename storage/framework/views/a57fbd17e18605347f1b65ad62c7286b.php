<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Arbitragem - Capoeirando</title>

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
<body>
    <main class="main-content" style="margin-left: 0; width: 100%;">
        <header class="topbar" style="justify-content: space-between;">
            <a href="<?php echo e(route('arbitro.painel')); ?>" style="display: flex; align-items: center; gap: 10px; font-size: 18px; font-weight: 700; color: var(--text-main); text-decoration: none;">
                <i class="fas fa-gavel" style="color: var(--primary);"></i>
                <span>Portal de Arbitragem</span>
            </a>

            <div class="user-menu">
                <button onclick="toggleTheme()" class="theme-toggle-btn" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; padding: 8px; border-radius: 50%; margin-right: 10px;" title="Alternar Tema Claro/Escuro">
                    <i id="theme-icon" class="fas fa-moon"></i>
                </button>
                <span>
                    Árbitro: <strong><?php echo e(Auth::guard('arbitro')->user()->nome); ?></strong>
                    <span class="badge-nivel" style="background-color: rgba(234, 179, 8, 0.15) !important; color: #eab308 !important;">Árbitro</span>
                </span>
                <form action="<?php echo e(route('arbitro.logout')); ?>" method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</button>
                </form>
            </div>
        </header>

        <div class="container-fluid">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</body>
</html>
<?php /**PATH C:\code\gestao_capoeira\resources\views/layouts/arbitro.blade.php ENDPATH**/ ?>