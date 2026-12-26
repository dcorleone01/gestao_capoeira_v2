@extends('layouts.arbitro')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1>Súmula de Arbitragem — {{ $competicao->nome }}</h1>
            <p>{{ \Carbon\Carbon::parse($competicao->data_evento)->format('d/m/Y') }} | {{ $competicao->local }}</p>
        </div>
        <a href="{{ route('arbitro.painel') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar à Mesa
        </a>
    </div>

    @if(session('success'))
        <div style="background: #065f46; color: #d1fae5; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i> {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('arbitro.sumula.store', $competicao->id) }}" method="POST">
        @csrf

        <div class="form-section">
            <div class="section-title"><i class="fas fa-sliders-h"></i> Dados do Jogo / Volta</div>
            <div class="form-grid">
                @if($jogosPendentes->isNotEmpty())
                    <div class="form-group col-12">
                        <label for="jogo_id">Jogo Pendente (Opcional)</label>
                        <select id="jogo_id" name="jogo_id" class="form-control">
                            <option value="">Selecione um jogo ou preencha manualmente...</option>
                            @foreach($jogosPendentes as $jogo)
                                <option value="{{ $jogo->id }}" {{ old('jogo_id') == $jogo->id ? 'selected' : '' }}>
                                    Jogo #{{ $jogo->id }} — {{ $jogo->fase ?? 'Geral' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="form-group col-4">
                    <label for="categoria">Categoria *</label>
                    <input type="text" id="categoria" name="categoria" class="form-control" value="{{ old('categoria', $competicao->categoria_peso_idade ?? 'Absoluto') }}" required>
                </div>
                <div class="form-group col-4">
                    <label for="fase">Fase *</label>
                    <select id="fase" name="fase" class="form-control" required>
                        <option value="Classificatória" {{ old('fase') == 'Classificatória' ? 'selected' : '' }}>Classificatória</option>
                        <option value="Quartas de Final" {{ old('fase') == 'Quartas de Final' ? 'selected' : '' }}>Quartas de Final</option>
                        <option value="Semifinal" {{ old('fase') == 'Semifinal' ? 'selected' : '' }}>Semifinal</option>
                        <option value="Final" {{ old('fase') == 'Final' ? 'selected' : '' }}>Final</option>
                    </select>
                </div>
                <div class="form-group col-4">
                    <label for="volta">Volta *</label>
                    <input type="text" id="volta" name="volta" class="form-control" value="{{ old('volta', '1ª Volta') }}" placeholder="Ex: 1ª Volta" required>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            <!-- Competidor 1 -->
            <div class="form-section" style="border-top: 3px solid #3b82f6;">
                <div class="section-title" style="color: #60a5fa;"><i class="fas fa-user"></i> Capoeirista 1</div>
                <div class="form-grid">
                    <div class="form-group col-12">
                        <label for="c1_id">Competidor 1 *</label>
                        @if($competidores->isNotEmpty())
                            <select id="c1_id" name="c1_id" class="form-control" required>
                                <option value="">Selecione...</option>
                                @foreach($competidores as $comp)
                                    <option value="{{ $comp->user_id }}" {{ old('c1_id') == $comp->user_id ? 'selected' : '' }}>
                                        {{ $comp->apelido_capoeira ?? ($comp->usuario->name ?? 'Atleta #'.$comp->user_id) }} ({{ $comp->categoria_inscrita }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="number" id="c1_id" name="c1_id" class="form-control" value="{{ old('c1_id') }}" placeholder="ID do Atleta 1" min="1" required>
                        @endif
                    </div>
                    <div class="form-group col-4">
                        <label for="c1_tecnica">Técnica (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c1_tecnica" name="c1_tecnica" class="form-control" value="{{ old('c1_tecnica') }}">
                    </div>
                    <div class="form-group col-4">
                        <label for="c1_ritmo">Ritmo (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c1_ritmo" name="c1_ritmo" class="form-control" value="{{ old('c1_ritmo') }}">
                    </div>
                    <div class="form-group col-4">
                        <label for="c1_uniforme">Uniforme (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c1_uniforme" name="c1_uniforme" class="form-control" value="{{ old('c1_uniforme') }}">
                    </div>
                    <div class="form-group col-12">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="wo_c1" value="1" {{ old('wo_c1') ? 'checked' : '' }}> Registrar W.O. para Capoeirista 1
                        </label>
                    </div>
                </div>
            </div>

            <!-- Competidor 2 -->
            <div class="form-section" style="border-top: 3px solid #ef4444;">
                <div class="section-title" style="color: #f87171;"><i class="fas fa-user"></i> Capoeirista 2</div>
                <div class="form-grid">
                    <div class="form-group col-12">
                        <label for="c2_id">Competidor 2 *</label>
                        @if($competidores->isNotEmpty())
                            <select id="c2_id" name="c2_id" class="form-control" required>
                                <option value="">Selecione...</option>
                                @foreach($competidores as $comp)
                                    <option value="{{ $comp->user_id }}" {{ old('c2_id') == $comp->user_id ? 'selected' : '' }}>
                                        {{ $comp->apelido_capoeira ?? ($comp->usuario->name ?? 'Atleta #'.$comp->user_id) }} ({{ $comp->categoria_inscrita }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="number" id="c2_id" name="c2_id" class="form-control" value="{{ old('c2_id') }}" placeholder="ID do Atleta 2" min="1" required>
                        @endif
                    </div>
                    <div class="form-group col-4">
                        <label for="c2_tecnica">Técnica (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c2_tecnica" name="c2_tecnica" class="form-control" value="{{ old('c2_tecnica') }}">
                    </div>
                    <div class="form-group col-4">
                        <label for="c2_ritmo">Ritmo (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c2_ritmo" name="c2_ritmo" class="form-control" value="{{ old('c2_ritmo') }}">
                    </div>
                    <div class="form-group col-4">
                        <label for="c2_uniforme">Uniforme (0-10)</label>
                        <input type="number" step="0.1" min="0" max="10" id="c2_uniforme" name="c2_uniforme" class="form-control" value="{{ old('c2_uniforme') }}">
                    </div>
                    <div class="form-group col-12">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="wo_c2" value="1" {{ old('wo_c2') ? 'checked' : '' }}> Registrar W.O. para Capoeirista 2
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="form-group">
                <label for="observacoes_arbitro">Observações / Ocorrências do Árbitro</label>
                <textarea id="observacoes_arbitro" name="observacoes_arbitro" class="form-control" rows="3" placeholder="Registre advertências ou observações relevantes...">{{ old('observacoes_arbitro') }}</textarea>
            </div>
            <div class="form-actions" style="margin-top: 16px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Súmula</button>
            </div>
        </div>
    </form>

    <div class="form-section">
        <div class="section-title"><i class="fas fa-history"></i> Súmulas Registradas nesta Competição</div>
        @if($sumulas->isEmpty())
            <p style="color: var(--text-muted);">Nenhuma súmula registrada ainda.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted); text-align: left;">
                        <th style="padding: 10px;">Fase / Volta</th>
                        <th style="padding: 10px;">Categoria</th>
                        <th style="padding: 10px;">Média C1</th>
                        <th style="padding: 10px;">Média C2</th>
                        <th style="padding: 10px;">Árbitro</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sumulas as $sumula)
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 10px;">{{ $sumula->fase }} — {{ $sumula->volta }}</td>
                            <td style="padding: 10px;">{{ $sumula->categoria }}</td>
                            <td style="padding: 10px; color: #60a5fa; font-weight: 600;">{{ number_format($sumula->c1_media, 2) }}</td>
                            <td style="padding: 10px; color: #f87171; font-weight: 600;">{{ number_format($sumula->c2_media, 2) }}</td>
                            <td style="padding: 10px; color: var(--text-muted);">{{ $sumula->arbitro->nome ?? 'Sistema' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
