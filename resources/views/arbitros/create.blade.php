@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Cadastrar Árbitro</h1>
        <p>Cadastre um árbitro na tabela própria com credenciais exclusivas para o Portal de Arbitragem (sem acesso ao sistema administrativo).</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('arbitros.store') }}" method="POST">
        @csrf

        <div class="form-section">
            <div class="section-title"><i class="fas fa-gavel"></i> 1. Dados do Árbitro</div>
            <div class="form-grid">
                <div class="form-group col-6">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" id="nome" name="nome" class="form-control" value="{{ old('nome') }}" required>
                </div>
                <div class="form-group col-3">
                    <label for="apelido">Apelido na Capoeira</label>
                    <input type="text" id="apelido" name="apelido" class="form-control" value="{{ old('apelido') }}">
                </div>
                <div class="form-group col-3">
                    <label for="graduacao">Titulação / Graduação</label>
                    <select id="graduacao" name="graduacao" class="form-control">
                        <option value="">Selecione...</option>
                        <option value="Mestre" {{ old('graduacao') == 'Mestre' ? 'selected' : '' }}>Mestre</option>
                        <option value="Contramestre" {{ old('graduacao') == 'Contramestre' ? 'selected' : '' }}>Contramestre</option>
                        <option value="Professor" {{ old('graduacao') == 'Professor' ? 'selected' : '' }}>Professor(a)</option>
                        <option value="Instrutor" {{ old('graduacao') == 'Instrutor' ? 'selected' : '' }}>Instrutor(a)</option>
                        <option value="Monitor" {{ old('graduacao') == 'Monitor' ? 'selected' : '' }}>Monitor(a)</option>
                    </select>
                </div>

                <div class="form-group col-4">
                    <label for="cpf">CPF</label>
                    <input type="text" id="cpf" name="cpf" class="form-control" placeholder="000.000.000-00" value="{{ old('cpf') }}">
                </div>
                <div class="form-group col-4">
                    <label for="celular">Celular</label>
                    <input type="text" id="celular" name="celular" class="form-control" placeholder="(00) 00000-0000" value="{{ old('celular') }}">
                </div>
                <div class="form-group col-4">
                    <label for="unidade_origem">Entidade / CTS de Origem</label>
                    <input type="text" id="unidade_origem" name="unidade_origem" class="form-control" placeholder="Ex: Matriz / Grupo" value="{{ old('unidade_origem') }}">
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-key"></i> 2. Credenciais Próprias de Login (Portal de Arbitragem)</div>
            <div class="form-grid">
                <div class="form-group col-8">
                    <label for="email">E-mail de Login do Árbitro *</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="arbitro@capoeirando.com" value="{{ old('email') }}" required>
                </div>
                <div class="form-group col-4">
                    <label for="ativo">Status da Conta *</label>
                    <select id="ativo" name="ativo" class="form-control" required>
                        <option value="1" {{ old('ativo', '1') == '1' ? 'selected' : '' }}>Ativo</option>
                        <option value="0" {{ old('ativo') == '0' ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>

                <div class="form-group col-6">
                    <label for="password">Senha de Acesso *</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo de 6 caracteres" required>
                </div>
                <div class="form-group col-6">
                    <label for="password_confirmation">Confirmar Senha *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repita a senha" required>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-clipboard-list"></i> 3. Observações</div>
            <div class="form-grid">
                <div class="form-group col-12">
                    <label for="observacoes">Notas / Experiência em Arbitragem</label>
                    <textarea id="observacoes" name="observacoes" class="form-control" rows="3" placeholder="Informações sobre atuação como árbitro...">{{ old('observacoes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('arbitros.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cadastrar Árbitro</button>
        </div>
    </form>
@endsection
