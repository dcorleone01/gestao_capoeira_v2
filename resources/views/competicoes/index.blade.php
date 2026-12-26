@extends('layouts.app')

@section('content')
    {{-- Container centralizado com largura máxima para padronizar o layout --}}
    <div style="max-width: 800px; margin: 0 auto; padding: 20px;">

        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
            <div>
                <h1>Competições</h1>
                <p style="color: #94a3b8;">Gerencie e acompanhe os eventos de capoeira.</p>
            </div>
            @if(auth()->user() && in_array(auth()->user()->nivel, ['admin', 'docente']))
                <a href="{{ route('competicoes.create') }}" style="background: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; text-decoration: none; font-weight: bold;">
                    + Nova Competição
                </a>
            @endif
        </div>

        @if(session('success'))
            <div style="background: #065f46; color: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filtros de Pesquisa --}}
        <form method="GET" action="{{ route('competicoes.index') }}" style="background: #0f172a; padding: 16px; border-radius: 12px; border: 1px solid #334155; margin-bottom: 24px; display: flex; gap: 12px; align-items: center;">
            <input type="text" name="pesquisa" value="{{ request('pesquisa') }}" placeholder="Pesquisar por nome..." class="form-control" style="flex: 1; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
            
            <select name="status" class="form-control" style="width: 200px; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
                <option value="">Todos os Status</option>
                <option value="Inscrições Abertas" {{ request('status') == 'Inscrições Abertas' ? 'selected' : '' }}>Inscrições Abertas</option>
                <option value="Em Andamento" {{ request('status') == 'Em Andamento' ? 'selected' : '' }}>Em Andamento</option>
                <option value="Finalizado" {{ request('status') == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
            </select>

            <button type="submit" style="background: #3b82f6; color: white; padding: 10px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                Filtrar
            </button>
        </form>

        {{-- Listagem de Competições --}}
        @if(isset($competicoes) && $competicoes->isEmpty())
            <div style="background: #0f172a; padding: 30px; border-radius: 12px; text-align: center; color: #94a3b8; border: 1px solid #334155;">
                <p>Nenhuma competição encontrada.</p>
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 16px;">
                @foreach($competicoes as $competicao)
                    <div style="background: #0f172a; border: 1px solid #334155; padding: 24px; border-radius: 12px; color: #fff;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                            <h3 style="color: #fbbf24; margin: 0; font-size: 20px;">{{ $competicao->nome }}</h3>
                            <span style="background: #1e293b; color: #60a5fa; padding: 4px 10px; border-radius: 20px; font-size: 12px; border: 1px solid #3b82f6;">
                                {{ $competicao->status }}
                            </span>
                        </div>

                        <p style="color: #94a3b8; margin: 6px 0;"><strong>Data:</strong> {{ \Carbon\Carbon::parse($competicao->data_evento)->format('d/m/Y') }}</p>
                        <p style="color: #94a3b8; margin: 6px 0;"><strong>Local:</strong> {{ $competicao->local }}</p>
                        @if($competicao->categoria_peso_idade)
                            <p style="color: #94a3b8; margin: 6px 0;"><strong>Categoria/Detalhes:</strong> {{ $competicao->categoria_peso_idade }}</p>
                        @endif

                        {{-- Botões de Ação --}}
                        <div style="display: flex; gap: 10px; margin-top: 20px; align-items: center; border-top: 1px solid #1e293b; padding-top: 16px;">
                            @if($competicao->status === 'Inscrições Abertas')
                                <a href="{{ route('competicoes.inscrever', $competicao->id) }}" style="background: #059669; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: bold;">
                                    Inscrever-se
                                </a>
                            @endif

                            @if(auth()->user() && in_array(auth()->user()->nivel, ['admin', 'docente']))
                                <a href="{{ route('competicoes.edit', $competicao->id) }}" style="background: #d97706; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: bold;">
                                    Editar
                                </a>

                                <form action="{{ route('competicoes.destroy', $competicao->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta competição?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #dc2626; color: white; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: bold;">
                                        Excluir
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection