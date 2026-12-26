@extends('layouts.app')

@section('content')
    <div class="page-header" style="margin-bottom: 32px;">
        <span style="background: rgba(234, 179, 8, 0.1); color: #facc15; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            <i class="fas fa-gavel"></i> Painel do Júri
        </span>
        <h1>Selecione uma Competição para Arbitrar</h1>
        <p>Abaixo estão listados os eventos ativos no sistema. Escolha um para abrir a mesa de notas.</p>
    </div>

    <div class="form-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        @forelse($competicoes as $item)
            <div style="background: #1e293b; border-radius: 12px; padding: 24px; border: 1px solid #334155; display: flex; flex-direction: column; justify-content: space-between; min-height: 200px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; background-color: #3b82f6; color: #fff;">
                            {{ $item->status }}
                        </span>
                        <span style="font-size: 0.85rem; color: #94a3b8;">
                            <i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($item->data_evento)->format('d/m/Y') }}
                        </span>
                    </div>

                    <h3 style="color: #fff; margin: 0 0 12px 0; font-size: 1.2rem; font-weight: 600;">{{ $item->nome }}</h3>
                    
                    <p style="color: #94a3b8; font-size: 0.85rem; margin: 0 0 6px 0;">
                        <i class="fas fa-map-marker-alt" style="color: #64748b; width: 16px;"></i> <strong>Local:</strong> {{ $item->local }}
                    </p>
                </div>

                <div style="margin-top: 20px; border-top: 1px solid #334155; padding-top: 16px;">
                    <a href="{{ route('competicoes.arbitragem', $item->id) }}" class="btn" style="background: #eab308; color: #0f172a; width: 100%; padding: 10px; font-weight: 600; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; transition: background 0.2s;">
                        <i class="fas fa-gavel"></i> Acessar Súmula de Notas
                    </a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 48px; background: #1e293b; border-radius: 8px; border: 1px dashed #334155;">
                <i class="fas fa-gavel" style="font-size: 3rem; color: #475569; margin-bottom: 16px;"></i>
                <p style="color: #94a3b8; margin: 0;">Nenhuma competição ativa disponível para arbitragem no momento.</p>
            </div>
        @endforelse
    </div>
@endsection