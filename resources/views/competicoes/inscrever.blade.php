@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Ficha de Inscrição</h1>
        <p>Você está se inscrevendo no evento: <strong>{{ $competicao->nome }}</strong></p>
    </div>

    @if ($errors->any())
        <div class="error-box" style="background-color: #ef4444; color: #fff; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-section">
        <form action="{{ route('competicoes.salvar_inscricao', $competicao->id) }}" method="POST">
            @csrf

            <div class="form-grid">
                <!-- Informações Automáticas do Usuário Logado -->
                <div class="form-group col-6">
                    <label>Nome Completo do Atleta</label>
                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled style="background: #334155; color: #94a3b8;">
                </div>

                <div class="form-group col-6">
                    <label>E-mail de Contato</label>
                    <input type="text" class="form-control" value="{{ auth()->user()->email }}" disabled style="background: #334155; color: #94a3b8;">
                </div>

                <!-- Dados Técnicos da Capoeira -->
                <div class="form-group col-4">
                    <label for="apelido_capoeira">Apelido na Capoeira</label>
                    <input type="text" name="apelido_capoeira" id="apelido_capoeira" class="form-control" placeholder="Ex: Relâmpago, Meia-Lua" value="{{ old('apelido_capoeira') }}">
                </div>

                <div class="form-group col-4">
                    <label for="graduacao_atual">Graduação / Corda Atual <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="graduacao_atual" id="graduacao_atual" class="form-control" placeholder="Ex: Corda Amarela, Graduado, Monitor" value="{{ old('graduacao_atual') }}" required>
                </div>

                <div class="form-group col-4">
                    <label for="academia_filial">Grupo / Associação / Academia</label>
                    <input type="text" name="academia_filial" id="academia_filial" class="form-control" placeholder="Ex: Grupo Capoeirando - Matriz" value="{{ old('academia_filial') }}">
                </div>

                <!-- Categoria Pretendida -->
                <div class="form-group col-12">
                    <label for="categoria_inscrita">Selecione a Categoria de Disputa <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="categoria_inscrita" id="categoria_inscrita" class="form-control" placeholder="Ex: Categoria Adulto Masculino (Até Corda Verde) ou Geral Infanto-Juvenil" value="{{ old('categoria_inscrita') ?? $competicao->categoria_peso_idade }}" required>
                    <small style="color: #94a3b8; display: block; margin-top: 4px;">Confirme a categoria exata descrita nas regras do campeonato.</small>
                </div>
            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: flex-end;">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="background: #475569;">Voltar ao Painel</a>
                <button type="submit" class="btn btn-primary" style="background-color: #10b981; border-color: #10b981;">Confirmar Minha Inscrição</button>
            </div>
        </form>
    </div>
@endsection