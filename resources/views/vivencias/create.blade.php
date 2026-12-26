@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Novo Material de Apoio (Vivência)</h1>
        <p>Disponibilize conteúdos, fundamentos, mídias ou documentos para enriquecer o aprendizado no CAPOEIRANDO.</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <!-- ADICIONADO O ENCTYPE AQUI -->
<form action="{{ route('vivencias.store') }}" method="POST" enctype="multipart/form-data">
    @csrf 

    <!-- Seção 1 (Sem alterações na estrutura) -->
    <div class="form-section">
        <div class="section-title"><i class="fas fa-book-open"></i> 1. Classificação do Material</div>
        <div class="form-grid">
            <div class="form-group col-6">
                <label>Título do Conteúdo *</label>
                <input type="text" name="titulo" class="form-control" placeholder="Ex: Toques de Berimbau: São Bento Grande" value="{{ old('titulo') }}" required>
            </div>
            <div class="form-group col-3">
                <label>Tipo de Mídia *</label>
                <select name="tipo_midia" class="form-control" required>
                    <option value="" disabled selected>Selecione...</option>
                    <option value="Video">Vídeo (Aula / Demonstração)</option>
                    <option value="Audio">Áudio / Música (Cantigas)</option>
                    <option value="Texto">Texto / Fundamento</option>
                    <option value="PDF">PDF / E-book / Apostila</option>
                </select>
            </div>
            <div class="form-group col-3">
                <label>Categoria *</label>
                <select name="categoria" class="form-control" required>
                    <option value="" disabled selected>Selecione...</option>
                    <option value="Toques e Cantigas">Toques e Cantigas</option>
                    <option value="Golpes e Movimentos">Golpes e Movimentação</option>
                    <option value="Historia">História da Capoeira</option>
                    <option value="Regras da Roda">Regras e Tradições da Roda</option>
                </select>
            </div>
        </div>
    </div>

    <!-- SEÇÃO 2 ATUALIZADA: Dividida para aceitar Link OU Arquivo Local -->
    <div class="form-section">
        <div class="section-title"><i class="fas fa-link"></i> 2. Acesso, Mídia e Público-Alvo</div>
        <div class="form-grid">
            <div class="form-group col-4">
                <label>Link Externo (YouTube / Drive)</label>
                <input type="url" name="link_externo" class="form-control" placeholder="https://youtube.com/..." value="{{ old('link_externo') }}">
            </div>

            <div class="form-group col-4">
                <label>Ou Upload de Arquivo Local (PDF, MP3, MP4)</label>
                <input type="file" name="arquivo_local" class="form-control" style="padding: 8px;">
            </div>

            <div class="form-group col-4">
                <label>Visibilidade do Material *</label>
                <select name="publico_alvo" class="form-control" required>
                    <option value="Todos">Todos (Alunos e Docentes)</option>
                    <option value="Docentes">Apenas Docentes / Mestres</option>
                    <option value="Alunos">Apenas Alunos</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Seção 3 e botões continuam iguais... -->

        <div class="form-section">
            <div class="section-title"><i class="fas fa-align-left"></i> 3. Conteúdo / Descrição Pedagógica</div>
            <div class="form-grid">
                <div class="form-group col-12">
                    <label>Texto descritivo, letra da música ou passo a passo técnico do fundamento</label>
                    <textarea name="conteudo_texto" class="form-control" rows="6" placeholder="Escreva aqui a fundamentação histórica, letras de ladainhas ou orientações sobre o material...">{{ old('conteudo_texto') }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('vivencias.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Publicar na Biblioteca</button>
        </div>
    </form>
@endsection