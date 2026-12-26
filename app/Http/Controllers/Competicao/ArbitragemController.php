<?php

namespace App\Http\Controllers\Competicao;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competicao;
use App\Models\Sumula;
use Illuminate\Support\Facades\Auth;

class ArbitragemController extends Controller
{   
    // Lista as competições disponíveis para arbitragem
    public function indexList()
    {
        $competicoes = Competicao::whereIn('status', ['Inscrições Abertas', 'Em Andamento'])
            ->orderBy('data_evento', 'asc')
            ->get();

        return view('competicoes.arbitragem_list', compact('competicoes'));
    }

    // Renomeado de create para index para atender à rota web.php
    public function index($confronto_id)
    {
        $competicao = Competicao::findOrFail($confronto_id);

        $jogosPendentes = \App\Models\Jogo::where('competicao_id', $confronto_id)
            ->whereNotIn('id', Sumula::pluck('jogo_id'))
            ->get();

        $atletasInscritos = \App\Models\Inscricao::where('competicao_id', $confronto_id)
            ->get();

        return view('competicoes.arbitragem', compact('confronto_id', 'competicao', 'jogosPendentes', 'atletasInscritos'));
    }

    public function store(Request $request, $confronto_id)
    {
        $request->validate([
            'categoria' => 'required',
            'fase'      => 'required',
        ]);

        $dados = [
            'competicao_id' => $confronto_id,
            'jogo_id'       => $request->jogo_id,
            'categoria'     => $request->categoria,
            'fase'          => $request->fase,
            'user_id'       => Auth::id(),
            'c1_tecnica'    => $request->has('wo_c1') ? 0 : $request->c1_tecnica,
            'c1_ritmo'      => $request->has('wo_c1') ? 0 : $request->c1_ritmo,
            'c1_uniforme'   => $request->has('wo_c1') ? 0 : $request->c1_uniforme,
            'c2_tecnica'    => $request->has('wo_c2') ? 0 : $request->c2_tecnica,
            'c2_ritmo'      => $request->has('wo_c2') ? 0 : $request->c2_ritmo,
            'c2_uniforme'   => $request->has('wo_c2') ? 0 : $request->c2_uniforme,
            'observacoes_arbitro' => $request->observacoes_arbitro,
        ];

        Sumula::create($dados);

        return redirect()->route('competicoes.index')
                         ->with('success', 'Súmula registrada com sucesso!');
    }
}