<?php

namespace App\Http\Controllers;

use App\Models\Vivencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class VivenciaController extends Controller
{
    /**
     * Exibe a listagem do acervo com suporte a filtros.
     */
    public function index(Request $request)
    {
        // Inicia a query do Eloquent na tabela de vivencias
        $query = Vivencia::query();

        // Filtro por palavra-chave (busca no título ou conteúdo de texto)
        if ($request->has('pesquisa') && $request->pesquisa != '') {
            $query->where(function($q) use ($request) {
                $q->where('titulo', 'like', '%' . $request->pesquisa . '%')
                  ->orWhere('conteudo_texto', 'like', '%' . $request->pesquisa . '%');
            });
        }

        // Filtro exato por Categoria
        if ($request->has('categoria') && $request->categoria != '') {
            $query->where('categoria', $request->categoria);
        }

        // Executa a busca ordenando pelos mais recentes
        $vivencias = $query->orderBy('created_at', 'desc')->get(); 

        return view('vivencias.index', compact('vivencias'));
    }

    /**
     * Exibe o formulário de cadastro de novos materiais.
     */
    public function create()
    {
        return view('vivencias.create');
    }

    /**
     * Recebe os dados do formulário e realiza o cadastro no banco.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo'        => 'required|string|max:255',
            'tipo_midia'    => 'required|string',
            'categoria'     => 'required|string',
            'link_externo'  => 'nullable|url',
            'publico_alvo'  => 'required|string',
            'conteudo_texto'=> 'nullable|string',
            'arquivo_local' => 'nullable|file|mimes:pdf,mp3,wav,mp4,mkv|max:40960', 
        ], [
            'titulo.required'     => 'O título do conteúdo é obrigatório.',
            'tipo_midia.required' => 'Selecione o tipo de mídia.',
            'categoria.required'  => 'Selecione a categoria do material.',
            'link_externo.url'    => 'O link inserido precisa ser uma URL válida.',
            'arquivo_local.mimes' => 'O arquivo enviado deve ser do tipo PDF, MP3, WAV, MP4 ou MKV.',
            'arquivo_local.max'   => 'O tamanho máximo permitido para o arquivo é de 40MB.',
        ]);

        $caminhoArquivo = null;

        if ($request->hasFile('arquivo_local') && $request->file('arquivo_local')->isValid()) {
            $nomeArquivo = time() . '.' . $request->file('arquivo_local')->getClientOriginalExtension();
            $request->file('arquivo_local')->move(public_path('uploads/vivencias'), $nomeArquivo);
            $caminhoArquivo = 'uploads/vivencias/' . $nomeArquivo;
        }

        Vivencia::create([
            'titulo'         => $validated['titulo'],
            'tipo_midia'     => $validated['tipo_midia'],
            'categoria'      => $validated['categoria'],
            'link_externo'   => $validated['link_externo'],
            'arquivo_path'   => $caminhoArquivo,
            'publico_alvo'   => $validated['publico_alvo'],
            'conteudo_texto' => $validated['conteudo_texto'],
            'status'         => true,
        ]);

        return redirect()->route('vivencias.index')->with('success', 'Material cadastrado com sucesso no acervo!');
    }

    /**
     * Exibe o formulário de edição de um material existente.
     */
    public function edit($id)
    {
        $vivencia = Vivencia::findOrFail($id);
        return view('vivencias.edit', compact('vivencia'));
    }

    /**
     * Atualiza os dados do material e gerencia a troca de arquivos físicos.
     */
    public function update(Request $request, $id)
    {
        $vivencia = Vivencia::findOrFail($id);

        $validated = $request->validate([
            'titulo'        => 'required|string|max:255',
            'tipo_midia'    => 'required|string',
            'categoria'     => 'required|string',
            'link_externo'  => 'nullable|url',
            'publico_alvo'  => 'required|string',
            'conteudo_texto'=> 'nullable|string',
            'status'        => 'required|in:0,1',
            'arquivo_local' => 'nullable|file|mimes:pdf,mp3,wav,mp4,mkv|max:40960',
        ], [
            'titulo.required'     => 'O título do conteúdo é obrigatório.',
            'tipo_midia.required' => 'Selecione o tipo de mídia.',
            'categoria.required'  => 'Selecione a categoria do material.',
            'link_externo.url'    => 'O link inserido precisa ser uma URL válida.',
            'arquivo_local.mimes' => 'O arquivo enviado deve ser do tipo PDF, MP3, WAV, MP4 ou MKV.',
            'arquivo_local.max'   => 'O tamanho máximo permitido para o arquivo é de 40MB.',
        ]);

        $caminhoArquivo = $vivencia->arquivo_path;

        if ($request->hasFile('arquivo_local') && $request->file('arquivo_local')->isValid()) {
            if ($vivencia->arquivo_path && File::exists(public_path($vivencia->arquivo_path))) {
                File::delete(public_path($vivencia->arquivo_path));
            }
            $nomeArquivo = time() . '.' . $request->file('arquivo_local')->getClientOriginalExtension();
            $request->file('arquivo_local')->move(public_path('uploads/vivencias'), $nomeArquivo);
            $caminhoArquivo = 'uploads/vivencias/' . $nomeArquivo;
        }

        $vivencia->update([
            'titulo'         => $validated['titulo'],
            'tipo_midia'     => $validated['tipo_midia'],
            'categoria'      => $validated['categoria'],
            'link_externo'   => $validated['link_externo'],
            'arquivo_path'   => $caminhoArquivo,
            'publico_alvo'   => $validated['publico_alvo'],
            'conteudo_texto' => $validated['conteudo_texto'],
            'status'         => $validated['status'],
        ]);

        return redirect()->route('vivencias.index')->with('success', 'Material actualizado com sucesso!');
    }

    /**
     * Remove o material do banco e o arquivo físico se existir.
     */
    public function destroy($id)
    {
        $vivencia = Vivencia::findOrFail($id);

        if ($vivencia->arquivo_path && File::exists(public_path($vivencia->arquivo_path))) {
            File::delete(public_path($vivencia->arquivo_path));
        }

        $vivencia->delete();

        return redirect()->route('vivencias.index')->with('success', 'Material removido com sucesso do acervo!');
    }
}