<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal do Árbitro - Login</title>

    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.remove('light');
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div style="text-align: center; margin-bottom: 12px;">
                <span style="background: rgba(234, 179, 8, 0.15); color: var(--primary); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-gavel"></i> ÁREA EXCLUSIVA DA ARBITRAGEM
                </span>
            </div>
            <h1>Portal do Árbitro</h1>
            <p>Entre com seu login próprio de árbitro para registrar súmulas.</p>

            @if ($errors->any())
                <div class="error-box">
                    <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('arbitro.login.submit') }}" method="POST">
                @csrf

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="email">E-mail do Árbitro</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="arbitro@email.com" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 28px;">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-gavel" style="margin-right: 8px;"></i> Acessar Mesa de Arbitragem
                </button>
            </form>

            <div style="margin-top: 20px; text-align: center; font-size: 13px; color: var(--text-muted);">
                <a href="{{ route('login') }}" style="color: var(--text-muted); text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Voltar ao login do sistema
                </a>
            </div>
        </div>
    </div>
</body>
</html>
