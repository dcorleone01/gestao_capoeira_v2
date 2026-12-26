@extends('layouts.app')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1>Vivencia</h1>
            <p>Explore o acervo de materiais de apoio: fundamentos, mídias, toques e documentos pedagógicos.</p>
        </div>
        <a href="{{ route('vivencias.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Novo Material
        </a>
    </div>

    @if(session('success'))
        <div class="success-box" style="background-color: #10b981; color: #fff; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('vivencias.index') }}" method="GET" class="form-section" style="margin-bottom: 24px;">
        <div class="form-grid" style="align-items: flex-end;">
            <div class="form-group col-6">
                <label>Pesquisar por título ou palavra-chave</label>
                <input type="text" name="pesquisa" placeholder="Ex: São Bento Grande, Rasteira..." class="form-control" value="{{ request('pesquisa') }}">
            </div>
            <div class="form-group col-4">
                <label>Filtrar Categoria</label>
                <select name="categoria" class="form-control">
                    <option value="">Todas as Categorias</option>
                    <option value="Toques e Cantigas" {{ request('categoria') == 'Toques e Cantigas' ? 'selected' : '' }}>Toques e Cantigas</option>
                    <option value="Golpes e Movimentos" {{ request('categoria') == 'Golpes e Movimentos' ? 'selected' : '' }}>Golpes e Movimentação</option>
                    <option value="Historia" {{ request('categoria') == 'Historia' ? 'selected' : '' }}>História da Capoeira</option>
                    <option value="Regras da Roda" {{ request('categoria') == 'Regras da Roda' ? 'selected' : '' }}>Regras e Tradições</option>
                </select>
            </div>
            <div class="form-group col-2" style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; height: 42px;"><i class="fas fa-filter"></i> Filtrar</button>
                @if(request('pesquisa') || request('categoria'))
                    <a href="{{ route('vivencias.index') }}" class="btn btn-secondary" style="height: 42px; display: flex; align-items: center; justify-content: center; background: #475569;" title="Limpar Filtros">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="form-grid">
        @forelse($vivencias as $item)
            <div class="form-group col-4" style="background: #1e293b; border-radius: 8px; padding: 20px; border: 1px solid #334155; display: flex; flex-direction: column; justify-content: space-between; min-height: 220px;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase;
                            @if($item->tipo_midia == 'Video') background-color: #ef4444; color: #fff;
                            @elseif($item->tipo_midia == 'Audio') background-color: #3b82f6; color: #fff;
                            @elseif($item->tipo_midia == 'PDF') background-color: #10b981; color: #fff;
                            @else background-color: #f59e0b; color: #fff; @endif">
                            @if($item->tipo_midia == 'Video') <i class="fas fa-video"></i> Vídeo
                            @elseif($item->tipo_midia == 'Audio') <i class="fas fa-music"></i> Áudio
                            @elseif($item->tipo_midia == 'PDF') <i class="fas fa-file-pdf"></i> PDF
                            @else <i class="fas fa-align-left"></i> Texto
                            @endif
                        </span>
                        
                        <span style="font-size: 0.8rem; color: #94a3b8;">
                            <i class="fas fa-eye"></i> {{ $item->publico_alvo }}
                        </span>
                    </div>

                    <h3 style="color: #fff; margin: 0 0 6px 0; font-size: 1.1rem; line-height: 1.4;">{{ $item->titulo }}</h3>
                    <small style="color: #f59e0b; font-weight: 500; display: block; margin-bottom: 12px;">
                        <i class="fas fa-tags"></i> {{ $item->categoria }}
                    </small>

                    <p style="color: #94a3b8; font-size: 0.875rem; margin: 0 0 16px 0; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $item->conteudo_texto ?? 'Sem descrição textual disponível.' }}
                    </p>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #334155; padding-top: 12px; margin-top: auto;">
                    <div>
                        @if($item->link_externo)
                            <a href="{{ $item->link_externo }}" target="_blank" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; background: #334155;">
                                <i class="fas fa-external-link-alt"></i> Acessar Link
                            </a>
                        @elseif($item->arquivo_path)
                            <a href="{{ asset($item->arquivo_path) }}" target="_blank" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; background: #10b981; border-color: #059669;">
                                <i class="fas fa-download"></i> Baixar/Ver Mídia
                            </a>
                        @endif
                    </div>
                    
                    <div style="display: flex; gap: 8px;">
                        <a href="{{ route('vivencias.edit', $item->id) }}" class="btn btn-secondary" style="padding: 6px 10px; font-size: 0.8rem;" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('vivencias.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Deseja realmente excluir este material?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary" style="padding: 6px 10px; font-size: 0.8rem; background: #991b1b; color: #fff; border-color: #7f1d1d;" title="Excluir">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="form-group col-12" style="text-align: center; padding: 40px; background: #1e293b; border-radius: 8px; border: 1px dashed #334155;">
                <i class="fas fa-folder-open" style="font-size: 3rem; color: #475569; margin-bottom: 12px;"></i>
                <p style="color: #94a3b8; margin: 0;">Nenhum material de apoio foi encontrado com os filtros aplicados.</p>
            </div>
        @endforelse
    </div>
@endsection