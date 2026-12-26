<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capoeirando</title>
    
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Overlay do Menu Mobile -->
    <div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleMobileMenu()"></div>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-drum"></i> Capoeirando
            <button onclick="toggleMobileMenu()" class="mobile-menu-close" title="Fechar Menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="sidebar-menu">
            
            <ul class="menu-list" style="margin-bottom: 15px; padding: 0;">
                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                </li>
            </ul>

            @if(Auth::user()->nivel === 'admin' || Auth::user()->nivel === 'docente')
                <div class="menu-category">
                    <i class="fas fa-folder-open"></i> Gestão e Diários
                </div>
                <ul class="menu-list">
                    @if(Auth::user()->nivel === 'admin')
                    <li class="menu-item">
                        <a href="{{ route('alunos.index') }}" class="menu-link {{ Request::is('alunos*') ? 'active' : '' }}">
                            <i class="fas fa-user-graduate"></i> Alunos
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('docentes.index') }}" class="menu-link {{ Request::is('docentes*') ? 'active' : '' }}">
                            <i class="fas fa-chalkboard-teacher"></i> Docentes
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('arbitros.index') }}" class="menu-link {{ Request::is('arbitros*') ? 'active' : '' }}">
                            <i class="fas fa-user-check"></i> Árbitros
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('usuarios.index') }}" class="menu-link {{ Request::is('usuarios*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i> Usuários
                        </a>
                    </li>
                    @endif
                    
                    <li class="menu-item">
                        <a href="{{ route('diarios.index') }}" class="menu-link {{ Request::is('diarios*') ? 'active' : '' }}">
                            <i class="fas fa-book-open"></i> Diário de Aula
                        </a>
                    </li>
                </ul>
            @endif

            <div class="menu-category">
                <i class="fas fa-star"></i> Atividades e Acervo
            </div>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{ route('vivencias.index') }}" class="menu-link {{ Request::is('vivencias*') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i> Vivência
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('competicoes.index') }}" class="menu-link {{ Request::is('competicoes*') ? 'active' : '' }}">
                        <i class="fas fa-trophy"></i> Competições
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('competicoes.arbitragem.index') }}" class="menu-link {{ request()->routeIs('competicoes.arbitragem*') ? 'active' : '' }}">
                        <i class="fas fa-gavel"></i> Arbitragem
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <!-- Botão Menu Hamburguer para Mobile -->
            <button onclick="toggleMobileMenu()" class="mobile-menu-toggle" title="Abrir Menu">
                <i class="fas fa-bars"></i>
            </button>

            <div class="user-menu">
                <button onclick="toggleTheme()" class="theme-toggle-btn" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; padding: 8px; border-radius: 50%; margin-right: 10px;" title="Alternar Tema Claro/Escuro">
                    <i id="theme-icon" class="fas fa-moon"></i>
                </button>
                <span>Olá, <strong>{{ Auth::user()->name }}</strong> <span class="badge-nivel">{{ Auth::user()->nivel }}</span></span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</button>
                </form>
            </div>
        </header>

        <div class="container-fluid">
            @yield('content')
        </div>
    </main>

    <!-- SweetAlert2 Flash Messages Handler -->
    @if (session('status') || session('success') || session('sucesso'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Sucesso!',
                    text: "{{ session('status') ?? session('success') ?? session('sucesso') }}",
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#eab308',
                    background: document.documentElement.classList.contains('light') ? '#ffffff' : '#18181b',
                    color: document.documentElement.classList.contains('light') ? '#0f172a' : '#f4f4f5'
                });
            });
        </script>
    @endif

    @if (session('error') || session('perigo') || $errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Atenção!',
                    text: "{{ session('error') ?? session('perigo') ?? ($errors->any() ? $errors->first() : '') }}",
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#eab308',
                    background: document.documentElement.classList.contains('light') ? '#ffffff' : '#18181b',
                    color: document.documentElement.classList.contains('light') ? '#0f172a' : '#f4f4f5'
                });
            });
        </script>
    @endif

</body>
</html>