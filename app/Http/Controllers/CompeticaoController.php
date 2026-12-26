<?php

namespace App\Http\Controllers;

use App\Models\Competicao;
use Illuminate\Http\Request;

class CompeticaoController extends Controller
{
    /**
     * Exibe a listagem de competições.
     */
    public function index(Request $request)
    {
        $query = Competicao::query();

        // Filtro por nome da competição
        if ($request->has('pesquisa') && $request->pesquisa != '') {
            $query->where('nome', 'like', '%' . $request->pesquisa . '%');
        }

        // Filtro por status (Inscrições Abertas, Em Andamento, Finalizado)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $competicoes = $query->orderBy('data_evento', 'asc')->get();

        return view('competicoes.index', compact('competicoes'));
    }

    public function create()
    {
        return view('competicoes.create');
    }

    /**
     * Armazena uma nova competição no banco de dados.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'                 => 'required|string|max:255',
            'data_evento'          => 'required|date',
            'local'                => 'required|string|max:255',
            'categoria_peso_idade' => 'nullable|string|max:255',
            'status'               => 'required|string|in:Inscrições Abertas,Em Andamento,Finalizado',
            'regras_observacoes'   => 'nullable|string',
        ], [
            'nome.required'        => 'O nome da competição é obrigatório.',
            'data_evento.required' => 'Insira a data do evento.',
            'local.required'       => 'Informe o local da competição.',
            'status.required'      => 'Defina o status inicial da competição.',
        ]);

        Competicao::create($validated);

        return redirect()->route('competicoes.index')->with('success', 'Competição criada com sucesso!');
    }

    /**
     * Exibe o formulário de inscrição para o aluno logado.
     */
    /**
     * Exibe o formulário de inscrição para o aluno logado.
     */
    public function formInscricao($id)
    {
        $competicao = Competicao::findOrFail($id);

        // Segurança: Evita inscrições se o evento não estiver aberto
        if ($competicao->status !== 'Inscrições Abertas') {
            return redirect()->route('dashboard')->with('error', 'As inscrições para esta competição já foram encerradas.');
        }

        // CORREÇÃO: Ajustado de 'competecos.inscrever' para 'competicoes.inscrever'
        return view('competicoes.inscrever', compact('competicao'));
    }

    /**
     * Processa e salva a inscrição do competidor no banco.
     */
    public function processarInscricao(Request $request, $id)
    {
        $competicao = Competicao::findOrFail($id);

        $validated = $request->validate([
            'apelido_capoeira'  => 'nullable|string|max:100',
            'graduacao_atual'   => 'required|string|max:100',
            'academia_filial'   => 'nullable|string|max:150',
            'categoria_inscrita'=> 'required|string|max:150',
        ], [
            'graduacao_atual.required'    => 'Informe sua graduação ou corda atual.',
            'categoria_inscrita.required' => 'Selecione a categoria que deseja competir.',
        ]);

        $jaInscrito = \App\Models\Competidor::where('competicao_id', $competicao->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($jaInscrito) {
            return redirect()->route('dashboard')->with('success', 'Você já está inscrito nesta competição!');
        }

        \App\Models\Competidor::create([
            'competicao_id'      => $competicao->id,
            'user_id'            => auth()->id(),
            'apelido_capoeira'   => $validated['apelido_capoeira'],
            'graduacao_atual'    => $validated['graduacao_atual'],
            'academia_filial'    => $validated['academia_filial'],
            'categoria_inscrita' => $validated['categoria_inscrita'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Sua inscrição na competição foi confirmada com sucesso!');
    }

    /**
     * Exibe a tela de arbitragem para uma competição específica.
     */
    public function arbitragem($id)
    {
        // Busca a competição dinamicamente ou retorna erro 404 caso não exista
        $competicao = Competicao::findOrFail($id);

        // Retorna a view injetando o objeto e o ID
        return view('competicoes.arbitragem', [
            'competicao' => $competicao,
            'competicao_id' => $id
        ]);
    }
/**
     * Lista as competições disponíveis para o árbitro selecionar.
     */
    public function listarArbitragens()
    {
        // Traz apenas competições que ainda podem ser arbitradas
        $competicoes = Competicao::whereIn('status', ['Inscrições Abertas', 'Em Andamento'])
            ->orderBy('data_evento', 'asc')
            ->get();

        return view('competicoes.arbitragem_selecionar', compact('competicoes'));
    }
    /**
     * Salva as notas enviadas pela súmula de arbitragem.
     */
    public function salvarArbitragem(Request $request, $id)
    {
        $competicao = Competicao::findOrFail($id);

        // Validação dos dados do formulário da súmula
        $validated = $request->validate([
            'c1_tecnica'   => 'required|numeric|min:0|max:10',
            'c1_ritmo'     => 'required|numeric|min:0|max:10',
            'c1_uniforme'  => 'required|numeric|min:0|max:10',
            'c2_tecnica'   => 'required|numeric|min:0|max:10',
            'c2_ritmo'     => 'required|numeric|min:0|max:10',
            'c2_uniforme'  => 'required|numeric|min:0|max:10',
            'observacoes_arbitro' => 'nullable|string',
        ]);

        // [Futuro]: Salvar os dados na tabela correspondente (ex: Sumula::create(...))

        return redirect()->route('competicoes.index')
            ->with('success', 'Súmula de arbitragem para "' . $competicao->nome . '" enviada com sucesso!');
    }

    /**
     * Exibe o formulário de edição da competição.
     */
    public function edit($id)
    {
        $competicao = Competicao::findOrFail($id);
        return view('competicoes.edit', compact('competicao'));
    }

    /**
     * Atualiza os dados da competição no banco de dados.
     */
    public function update(Request $request, $id)
    {
        $competicao = Competicao::findOrFail($id);

        $validated = $request->validate([
            'nome'                 => 'required|string|max:255',
            'data_evento'          => 'required|date',
            'local'                => 'required|string|max:255',
            'categoria_peso_idade' => 'nullable|string|max:255',
            'status'               => 'required|string|in:Inscrições Abertas,Em Andamento,Finalizado',
            'regras_observacoes'   => 'nullable|string',
        ]);

        $competicao->update($validated);

        return redirect()->route('competicoes.index')->with('success', 'Competição atualizada com sucesso!');
    }

    /**
     * Remove a competição do banco de dados.
     */
    public function destroy($id)
    {
        $competicao = Competicao::findOrFail($id);
        $competicao->delete();

        return redirect()->route('competicoes.index')->with('success', 'Competição excluída com sucesso!');
    }
}