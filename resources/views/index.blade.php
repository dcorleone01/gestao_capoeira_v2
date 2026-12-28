<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Sendero Capoeira — Em breve</title>
    <meta name="description" content="Sendero Capoeira. Estamos preparando novidades — aguarde, em breve estaremos no ar.">
    <style>
        :root {
            --bg-canvas: #ffffff;
            --bg-subtle: #fafafa;
            --text-primary: #1c1c20;
            --text-secondary: #52525b;
            --border-subtle: #e4e4e7;
            --brand-red: #e5272b;
            --brand-red-hover: #c41d21;
            --brand-red-soft: #fef2f2;
            --focus-ring: #e5272b;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background-color: var(--bg-canvas);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, Helvetica, Arial, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        body {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            border-top: 4px solid var(--brand-red);
            padding:
                max(24px, env(safe-area-inset-top))
                max(20px, env(safe-area-inset-right))
                max(24px, env(safe-area-inset-bottom))
                max(20px, env(safe-area-inset-left));
        }

        .page {
            width: 100%;
            max-width: 640px;
            margin: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 32px;
        }

        .logo-wrap {
            width: 100%;
            max-width: 420px;
            padding: 0 8px;
        }

        .logo-wrap img {
            display: block;
            width: 100%;
            height: auto;
            user-select: none;
        }

        .divider {
            width: 56px;
            height: 3px;
            background-color: var(--brand-red);
            border-radius: 999px;
        }

        .message {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        h1 {
            margin: 0;
            font-size: clamp(1.5rem, 4.5vw, 2.25rem);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--text-primary);
            text-wrap: balance;
        }

        .subtitle {
            margin: 0;
            font-size: clamp(1rem, 2.4vw, 1.125rem);
            color: var(--text-secondary);
            max-width: 44ch;
            text-wrap: pretty;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 12px;
            padding-top: 8px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            min-width: 44px;
            padding: 10px 24px;
            border-radius: 8px;
            background-color: var(--brand-red);
            color: #ffffff;
            font-size: 0.9375rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 150ms ease-out, transform 150ms ease-out;
        }

        .btn-primary:hover {
            background-color: var(--brand-red-hover);
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        .btn-primary:focus-visible {
            outline: 2px solid var(--focus-ring);
            outline-offset: 3px;
        }

        .btn-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .footer {
            width: 100%;
            max-width: 640px;
            margin: 32px auto 0;
            padding-top: 20px;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--brand-red);
            flex-shrink: 0;
        }

        @media (prefers-reduced-motion: reduce) {
            .btn-primary {
                transition: none;
            }
            .btn-primary:active {
                transform: none;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="logo-wrap">
            <img
                src="{{ asset('images/logo-sendero.jpg') }}"
                alt="Logotipo Sendero Capoeira"
                width="1599"
                height="1131"
                fetchpriority="high"
            >
        </div>

        <div class="divider" aria-hidden="true"></div>

        <div class="message">
            <h1>Aguarde, estamos preparando novidades</h1>
            <p class="subtitle">
                O novo portal da Sendero Capoeira está em construção. Em breve você poderá acompanhar aulas, eventos e informações por aqui.
            </p>
        </div>

        <div class="actions">
            <a href="{{ route('login') }}" class="btn-primary">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>Acessar sistema</span>
            </a>
        </div>
    </main>

    <footer class="footer" role="status" aria-live="polite">
        <span class="status-dot" aria-hidden="true"></span>
        <span>senderocapoeira.com.br</span>
    </footer>
</body>
</html>
