@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Editar Material: {{ $vivencia->titulo }}</h1>
        <p>Modifique as informações, mídias ou restrições de acesso deste conteúdo pedagógico.</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('vivencias.update', $vivencia->id) }}" method="POST">
        @csrf 
        @method('PUT')

        <div class="form-section">
            <div class="section-title"><i class="fas fa-book-open"></i> 1. Classificação do Material</div>
            <div class="form-grid">
                <div class="form-group col-6">
                    <label>Título do Conteúdo *</label>
                    <input type="text" name="titulo" class="form-control" value="{{ $vivencia->titulo }}" required>
                </div>

                <div class="form-group col-3">
                    <label>Tipo de Mídia *</label>
                    <select name="tipo_midia" class="form-control" required>
                        <option value="Video" {{ $vivencia->tipo_midia == 'Video' ? 'selected' : '' }}>Vídeo (Aula / Demonstração)</option>
                        <option value="Audio" {{ $vivencia->tipo_midia == 'Audio' ? 'selected' : '' }}>Áudio / Música (Cantigas)</option>
                        <option value="Texto" {{ $vivencia->tipo_midia == 'Texto' ? 'selected' : '' }}>Texto / Fundamento</option>
                        <option value="PDF" {{ $vivencia->tipo_midia == 'PDF' ? 'selected' : '' }}>PDF / E-book / Apostila</option>
                    </select>
                </div>

                <div class="form-group col-3">
                    <label>Categoria *</label>
                    <select name="categoria" class="form-control" required>
                        <option value="Toques e Cantigas" {{ $vivencia->categoria == 'Toques e Cantigas' ? 'selected' : '' }}>Toques e Cantigas</option>
                        <option value="Golpes e Movimentos" {{ $vivencia->categoria == 'Golpes e Movimentos' ? 'selected' : '' }}>Golpes e Movimentação</option>
                        <option value="Historia" {{ $vivencia->categoria == 'Historia' ? 'selected' : '' }}>História da Capoeira</option>
                        <option value="Regras da Roda" {{ $vivencia->categoria == 'Regras da Roda' ? 'selected' : '' }}>Regras e Tradições da Roda</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-link"></i> 2. Acesso, Visibilidade e Status</div>
            <div class="form-grid">
                <!-- Link Externo -->
                <div class="form-group col-5">
                    <label>Link Externo / URL do Conteúdo</label>
                    <input type="url" name="link_externo" class="form-control" value="{{ $vivencia->link_externo }}">
                </div>

                <!-- Público-Alvo -->
                <div class="form-group col-4">
                    <label>Visibilidade do Material *</label>
                    <select name="publico_alvo" class="form-control" required>
                        <option value="Todos" {{ $vivencia->publico_alvo == 'Todos' ? 'selected' : '' }}>Todos (Alunos e Docentes)</option>
                        <option value="Docentes" {{ $vivencia->publico_alvo == 'Docentes' ? 'selected' : '' }}>Apenas Docentes / Mestres</option>
                        <option value="Alunos" {{ $vivencia->publico_alvo == 'Alunos' ? 'selected' : '' }}>Apenas Alunos</option>
                    </select>
                </div>

                <!-- Status de Disponibilidade -->
                <div class="form-group col-3">
                    <label>Status do Material *</label>
                    <select name="status" class="form-control" required>
                        <option value="1" {{ $vivencia->status == '1' ? 'selected' : '' }}>Disponível / Ativo</option>
                        <option value="0" {{ $vivencia->status == '0' ? 'selected' : '' }}>Arquivado / Oculto</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-title"><i class="fas fa-align-left"></i> 3. Conteúdo / Descrição Pedagógica</div>
            <div class="form-grid">
                <div class="form-group col-12">
                    <label>Texto descritivo, letra da música ou passo a passo técnico do fundamento</label>
                    <textarea name="conteudo_texto" class="form-control" rows="6">{{ $vivencia->conteudo_texto }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('vivencias.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Atualizar Material</button>
        </div>
    </form>
@endsection