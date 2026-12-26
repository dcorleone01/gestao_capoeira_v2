<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Gestão Capoeirax</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar Centralizada -->
        <div class="w-64 bg-gray-900 text-white flex flex-col shadow-lg">
            <div class="p-5 text-xl font-bold tracking-wider text-center border-b border-gray-800 bg-gray-950">
                Painel Admin
            </div>
            
            <nav class="flex-1 p-4 space-y-3 overflow-y-auto" x-data="{ openAcessos: true, openAcademico: true }">
                <!-- Seção Principal -->
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 rounded bg-gray-800 text-white font-medium hover:bg-gray-700 transition">
                        📊 Dashboard
                    </a>
                </div>

                <!-- Controle de Acessos (Retrátil) -->
                <div class="border-b border-gray-800 pb-2">
                    <button @click="openAcessos = !openAcessos" class="w-full flex justify-between items-center px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider hover:text-white transition">
                        <span>Controle de Acessos</span>
                        <span x-text="openAcessos ? '▲' : '▼'" class="text-[10px]"></span>
                    </button>
                    <div x-show="openAcessos" x-transition class="space-y-1 mt-1 pl-2">
                        <a href="{{ route('usuarios.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 text-gray-300 text-sm transition">👥 Usuários e Permissões</a>
                        <a href="{{ route('docentes.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 text-gray-300 text-sm transition">👨‍🏫 Docentes</a>
                        <a href="{{ route('arbitros.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 text-gray-300 text-sm transition">⚖️ Árbitros</a>
                        <a href="{{ route('alunos.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 text-gray-300 text-sm transition">🥋 Alunos/Atletas</a>
                    </div>
                </div>

                <!-- Acadêmico (Retrátil) -->
                <div class="pb-2">
                    <button @click="openAcademico = !openAcademico" class="w-full flex justify-between items-center px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider hover:text-white transition">
                        <span>Acadêmico & Gestão</span>
                        <span x-text="openAcademico ? '▲' : '▼'" class="text-[10px]"></span>
                    </button>
                    <div x-show="openAcademico" x-transition class="space-y-1 mt-1 pl-2">
                        <a href="{{ route('diarios.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 text-gray-300 text-sm transition">📖 Diários de Aula</a>
                        <a href="{{ route('vivencias.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 text-gray-300 text-sm transition">📜 Acervo / Vivências</a>
                    </div>
                </div>
            </nav>

            <div class="p-4 border-t border-gray-800 bg-gray-950 flex justify-between items-center">
                <a href="{{ route('dashboard') }}" class="text-xs text-gray-400 hover:text-white transition">← Voltar ao Site</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 font-semibold transition">Sair</button>
                </form>
            </div>
        </div>

        <!-- Conteúdo Principal -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white shadow px-6 py-4 flex justify-between items-center border-b">
                <h1 class="text-xl font-semibold text-gray-800">Visão Geral do Sistema</h1>
                <span class="text-sm font-medium text-gray-600 bg-gray-100 px-3 py-1 rounded-full">Painel Administrativo</span>
            </header>

            <main class="p-6">
                <!-- Cards de Estatísticas Acadêmicas -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-blue-500">
                        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total de Alunos</p>
                        <p class="text-3xl font-extrabold text-gray-800 mt-2">{{ $totalAlunos }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-green-500">
                        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Docentes Cadastrados</p>
                        <p class="text-3xl font-extrabold text-gray-800 mt-2">{{ $totalDocentes }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-amber-500">
                        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Árbitros Cadastrados</p>
                        <p class="text-3xl font-extrabold text-gray-800 mt-2">{{ $totalArbitros }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-purple-500">
                        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Diários de Aula</p>
                        <p class="text-3xl font-extrabold text-gray-800 mt-2">{{ $totalDiarios }}</p>
                    </div>
                </div>

                <!-- Seção de Instrução -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 mb-2">Central Acadêmica Configurada</h2>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        O painel agora está concentrado exclusivamente nas operações de controle de acessos, gestão de alunos, docentes, diários de aula e acervo de vivências. 
                    </p>
                </div>
            </main>
        </div>
    </div>

</body>
</html>