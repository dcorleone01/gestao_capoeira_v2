@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Nova Competição</h1>
        <p>Preencha os dados básicos e defina os regulamentos para abertura das inscrições.</p>
    </div>

    @if ($errors->any())
        <div class="error-box" style="background-color: #ef4444; color: #fff; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <strong style="display: block; margin-bottom: 4px;"><i class="fas fa-exclamation-triangle"></i> Por favor, corrija os erros abaixo:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-section">
        <form action="{{ route('competicoes.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group col-12">
                    <label for="nome">Nome da Competição / Torneio <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="nome" id="nome" class="form-control" placeholder="Ex: I Campeonato de Jogos Técnicos Muzenza 2026" value="{{ old('nome') }}" required>
                </div>

                <div class="form-group col-4">
                    <label for="data_evento">Data de Realização <span style="color: #ef4444;">*</span></label>
                    <input type="date" name="data_evento" id="data_evento" class="form-control" value="{{ old('data_evento') }}" required>
                </div>

                <div class="form-group col-8">
                    <label for="local">Local do Evento (Endereço/Arena) <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="local" id="local" class="form-control" placeholder="Ex: Ginásio Central, Arena de Esportes ou Sede Principal" value="{{ old('local') }}" required>
                </div>

                <div class="form-group col-6">
                    <label for="categoria_peso_idade">Divisão de Categorias (Idade, Peso ou Graduação)</label>
                    <input type="text" name="categoria_peso_idade" id="categoria_peso_idade" class="form-control" placeholder="Ex: Adulto Absoluto, Mirim (7-9 anos), Cordas Azuis" value="{{ old('categoria_peso_idade') }}">
                    <small style="color: #94a3b8; display: block; margin-top: 4px;">Deixe em branco se o evento aceitar todas as categorias.</small>
                </div>

                <div class="form-group col-6">
                    <label for="status">Status Inicial <span style="color: #ef4444;">*</span></label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Inscrições Abertas" {{ old('status') == 'Inscrições Abertas' ? 'selected' : '' }}>Inscrições Abertas</option>
                        <option value="Em Andamento" {{ old('status') == 'Em Andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="Finalizado" {{ old('status') == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                    </select>
                </div>

                <div class="form-group col-12">
                    <label for="regras_observacoes">Regulamento, Toques Avaliados e Critérios de Pontuação</label>
                    <textarea name="regras_observacoes" id="regras_observacoes" class="form-control" rows="6" placeholder="Ex: Jogos de 45s. Ritmos: São Bento Grande e Benguela. Critérios de avaliação baseados em: Tradição, Técnica, Volume de Jogo e Respeito ao Toque do Berimbau. Proibido golpes traumáticos intencionais.">{{ old('regras_observacoes') }}</textarea>
                </div>
            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: flex-end;">
                <a href="{{ route('competicoes.index') }}" class="btn btn-secondary" style="background: #475569;">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Competição</button>
            </div>
        </form>
    </div>
@endsection