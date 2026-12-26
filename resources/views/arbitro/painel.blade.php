@extends('layouts.arbitro')

@section('content')
    <div class="page-header" style="margin-bottom: 32px;">
        <h1>Mesa de Arbitragem</h1>
        <p>Bem-vindo, <strong>{{ $arbitro->apelido ?? $arbitro->nome }}</strong>. Selecione uma competição ou confronto para lançar as súmulas.</p>
    </div>

    @if(session('success'))
        <div style="background: #065f46; color: #d1fae5; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid-stats" style="margin-bottom: 32px;">
        <div class="card-stat">
            <div class="info">
                <h3>Competições Disponíveis</h3>
                <p>{{ $competicoes->count() }}</p>
            </div>
            <div class="icon-box icon-amber"><i class="fas fa-trophy"></i></div>
        </div>
        <div class="card-stat">
            <div class="info">
                <h3>Confrontos Sorteados</h3>
                <p>{{ $confrontos->count() }}</p>
            </div>
            <div class="icon-box icon-blue"><i class="fas fa-people-arrows"></i></div>
        </div>
        <div class="card-stat">
            <div class="info">
                <h3>Súmulas Assinadas por Você</h3>
                <p>{{ $totalSumulas }}</p>
            </div>
            <div class="icon-box icon-green"><i class="fas fa-clipboard-check"></i></div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-trophy"></i> Competições Ativas para Arbitragem</div>

        @if($competicoes->isEmpty())
            <p style="color: var(--text-muted);">Nenhuma competição aberta ou em andamento no momento.</p>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
                @foreach($competicoes as $competicao)
                    <div style="background: var(--bg-input); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
                        <div>
                            <span style="background: rgba(59, 130, 246, 0.15); color: #60a5fa; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                {{ $competicao->status }}
                            </span>
                            <h3 style="margin: 10px 0 6px 0; font-size: 18px;">{{ $competicao->nome }}</h3>
                            <p style="color: var(--text-muted); font-size: 13px; margin: 0;">
                                <i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($competicao->data_evento)->format('d/m/Y') }}
                                &nbsp;|&nbsp;
                                <i class="fas fa-map-marker-alt"></i> {{ $competicao->local }}
                            </p>
                        </div>

                        <a href="{{ route('arbitro.competicao', $competicao->id) }}" class="btn btn-primary" style="justify-content: center;">
                            <i class="fas fa-gavel"></i> Lançar Súmulas
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if($confrontos->isNotEmpty())
        <div class="form-section">
            <div class="section-title"><i class="fas fa-people-arrows"></i> Confrontos Sorteados</div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
                @foreach($confrontos as $confronto)
                    <div style="background: var(--bg-input); border: 1px solid var(--border-color); border-radius: 12px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong style="color: var(--primary);">Confronto #{{ $confronto->id }}</strong>
                            <span style="font-size: 12px; color: var(--text-muted);">{{ $confronto->categoria->nome ?? 'Geral' }} ({{ $confronto->fase }})</span>
                        </div>
                        <div style="font-size: 14px;">
                            <span style="color: #60a5fa; font-weight: 600;">{{ $confronto->atleta1->nome ?? 'Atleta 1' }}</span>
                            <span style="color: var(--primary); margin: 0 6px;">VS</span>
                            <span style="color: #f87171; font-weight: 600;">{{ $confronto->atleta2->nome ?? 'Atleta 2' }}</span>
                        </div>
                        <a href="{{ route('arbitro.confronto', $confronto->id) }}" class="btn btn-primary" style="justify-content: center;">
                            <i class="fas fa-clipboard-list"></i> Arbitrar Confronto
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
