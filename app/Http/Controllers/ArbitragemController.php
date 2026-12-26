<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sumula;
use Illuminate\Support\Facades\Auth;

class ArbitragemController extends Controller
{   

    public function create($competicao_id)
{
    // 1. Buscamos a competição para exibir o nome no topo, se necessário
    $competicao = \App\Models\Competicao::find($competicao_id);

    // 2. Buscamos os jogos pendentes
    $jogosPendentes = \App\Models\Jogo::where('competicao_id', $competicao_id)
        ->whereNotIn('id', \App\Models\Sumula::pluck('jogo_id'))
        ->get();

    // Busca atletas inscritos para preencher os selects
    $atletasInscritos = \App\Models\Inscricao::where('competicao_id', $competicao_id)
        ->get();

    // 3. Enviamos AMBAS as variáveis para a view
    return view('competicoes.arbitragem', compact('competicao_id', 'competicao', 'jogosPendentes', 'atletasInscritos'));
}

    public function store(Request $request, $competicao_id)
    {
        // 1. Validar inputs (tornar notas opcionais se for W.O.)
        $request->validate([
            'categoria' => 'required',
            'fase'      => 'required',
        ]);

        $dados = [
            'competicao_id' => $competicao_id,
            'jogo_id'       => $request->jogo_id,
            'categoria'     => $request->categoria,
            'fase'          => $request->fase,
            'user_id'       => Auth::id(),
            // Se for WO, definimos as notas como 0
            'c1_tecnica'    => $request->has('wo_c1') ? 0 : $request->c1_tecnica,
            'c1_ritmo'      => $request->has('wo_c1') ? 0 : $request->c1_ritmo,
            'c1_uniforme'   => $request->has('wo_c1') ? 0 : $request->c1_uniforme,
            'c2_tecnica'    => $request->has('wo_c2') ? 0 : $request->c2_tecnica,
            'c2_ritmo'      => $request->has('wo_c2') ? 0 : $request->c2_ritmo,
            'c2_uniforme'   => $request->has('wo_c2') ? 0 : $request->c2_uniforme,
            'observacoes_arbitro' => $request->observacoes_arbitro,
        ];

        Sumula::create($dados);

        return redirect()->route('competicoes.ranking', $competicao_id)
                         ->with('success', 'Súmula registrada com sucesso!');
    }
}