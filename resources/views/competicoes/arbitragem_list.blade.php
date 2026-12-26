@extends('layouts.app')

@section('content')
    <div style="max-width: 800px; margin: 0 auto; padding: 20px;">
        
        <div class="page-header" style="margin-bottom: 32px;">
            <h1>Painel de Arbitragem</h1>
            <p style="color: #94a3b8;">Selecione uma competição ou confronto para lançar as súmulas.</p>
        </div>

        @if(session('success'))
            <div style="background: #065f46; color: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Verifica se temos competições disponíveis --}}
        @if(isset($competicoes) && $competicoes->isEmpty())
            <div style="background: #0f172a; padding: 30px; border-radius: 12px; text-align: center; color: #94a3b8; border: 1px solid #334155;">
                <p>Nenhuma competição disponível para arbitragem no momento.</p>
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 16px;">
                @foreach($competicoes ?? [] as $competicao)
                    <div style="background: #0f172a; border: 1px solid #334155; padding: 20px; border-radius: 12px; color: #fff; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="color: #fbbf24; margin: 0 0 6px 0;">{{ $competicao->nome }}</h4>
                            <p style="color: #94a3b8; margin: 0; font-size: 14px;">
                                <strong>Data:</strong> {{ \Carbon\Carbon::parse($competicao->data_evento)->format('d/m/Y') }} | <strong>Status:</strong> {{ $competicao->status }}
                            </p>
                        </div>
                        
                        {{-- Link ajustado para abrir a arbitragem da competição correspondente --}}
                        <a href="{{ route('competicoes.arbitragem', $competicao->id) }}" style="background: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px;">
                            Arbitrar
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection