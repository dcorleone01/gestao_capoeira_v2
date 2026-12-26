@extends('layouts.app')

@section('content')
    <div class="page-header" style="margin-bottom: 32px;">
        <h1>Editar Competição</h1>
        <p>Atualize os dados do evento.</p>
    </div>

    <div style="background: #0f172a; border: 1px solid #334155; padding: 24px; border-radius: 12px; color: #fff;">
        <form action="{{ route('competicoes.update', $competicao->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Nome da Competição:</label>
                <input type="text" name="nome" value="{{ old('nome', $competicao->nome) }}" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Data do Evento:</label>
                <input type="date" name="data_evento" value="{{ old('data_evento', $competicao->data_evento) }}" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Local:</label>
                <input type="text" name="local" value="{{ old('local', $competicao->local) }}" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Categoria / Peso / Idade:</label>
                <input type="text" name="categoria_peso_idade" value="{{ old('categoria_peso_idade', $competicao->categoria_peso_idade) }}" class="form-control" style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Status:</label>
                <select name="status" class="form-control" required style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px;">
                    <option value="Inscrições Abertas" {{ $competicao->status == 'Inscrições Abertas' ? 'selected' : '' }}>Inscrições Abertas</option>
                    <option value="Em Andamento" {{ $competicao->status == 'Em Andamento' ? 'selected' : '' }}>Em Andamento</option>
                    <option value="Finalizado" {{ $competicao->status == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 6px; color: #cbd5e1;">Regras / Observações:</label>
                <textarea name="regras_observacoes" class="form-control" style="width: 100%; padding: 10px; background: #1e293b; color: #fff; border: 1px solid #475569; border-radius: 6px; height: 100px;">{{ old('regras_observacoes', $competicao->regras_observacoes) }}</textarea>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" style="background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                    Salvar Alterações
                </button>
                <a href="{{ route('competicoes.index') }}" style="background: #64748b; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection