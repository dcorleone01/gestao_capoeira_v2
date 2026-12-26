<?php

namespace App\Http\Controllers;

use App\Models\Competicao;
use App\Models\Competicao\Confronto;
use App\Models\Competicao\Sumula as CompSumula;
use App\Models\Competidor;
use App\Models\Jogo;
use App\Models\Sumula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArbitroPortalController extends Controller
{
    /**
     * Painel inicial exclusivo do árbitro.
     */
    public function index()
    {
        $arbitro = Auth::guard('arbitro')->user();

        $competicoes = Competicao::whereIn('status', ['Inscrições Abertas', 'Em Andamento'])
            ->orderBy('data_evento', 'asc')
            ->get();

        $confrontos = Confronto::with(['categoria', 'atleta1', 'atleta2'])
            ->orderBy('id', 'desc')
            ->get();

        $totalSumulas = Sumula::where('arbitro_id', $arbitro->id)->count()
            + CompSumula::where('arbitro_id', $arbitro->id)->count();

        return view('arbitro.painel', compact('arbitro', 'competicoes', 'confrontos', 'totalSumulas'));
    }

    /**
     * Exibe a tela de súmula de uma competição para o árbitro autenticado.
     */
    public function competicao($id)
    {
        $arbitro = Auth::guard('arbitro')->user();
        $competicao = Competicao::findOrFail($id);

        $competidores = Competidor::with('usuario')
            ->where('competicao_id', $competicao->id)
            ->get();

        $jogosPendentes = Jogo::where('competicao_id', $competicao->id)
            ->whereNotIn('id', Sumula::whereNotNull('jogo_id')->pluck('jogo_id'))
            ->get();

        $sumulas = Sumula::with('arbitro')
            ->where('competicao_id', $competicao->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('arbitro.competicao', compact('arbitro', 'competicao', 'competidores', 'jogosPendentes', 'sumulas'));
    }

    /**
     * Registra uma súmula de competição assinada pelo árbitro.
     */
    public function salvarSumula(Request $request, $id)
    {
        $arbitro = Auth::guard('arbitro')->user();
        $competicao = Competicao::findOrFail($id);

        $validated = $request->validate([
            'jogo_id' => ['nullable', 'exists:jogos,id'],
            'categoria' => ['required', 'string', 'max:100'],
            'fase' => ['required', 'string', 'max:100'],
            'volta' => ['required', 'string', 'max:100'],
            'c1_id' => ['required', 'integer', 'min:1'],
            'c2_id' => ['required', 'integer', 'min:1', 'different:c1_id'],
            'c1_tecnica' => ['required_without:wo_c1', 'nullable', 'numeric', 'min:0', 'max:10'],
            'c1_ritmo' => ['required_without:wo_c1', 'nullable', 'numeric', 'min:0', 'max:10'],
            'c1_uniforme' => ['required_without:wo_c1', 'nullable', 'numeric', 'min:0', 'max:10'],
            'c2_tecnica' => ['required_without:wo_c2', 'nullable', 'numeric', 'min:0', 'max:10'],
            'c2_ritmo' => ['required_without:wo_c2', 'nullable', 'numeric', 'min:0', 'max:10'],
            'c2_uniforme' => ['required_without:wo_c2', 'nullable', 'numeric', 'min:0', 'max:10'],
            'observacoes_arbitro' => ['nullable', 'string'],
        ], [
            'c2_id.different' => 'Selecione dois competidores diferentes.',
        ]);

        Sumula::create([
            'competicao_id' => $competicao->id,
            'jogo_id' => $validated['jogo_id'] ?? null,
            'categoria' => $validated['categoria'],
            'fase' => $validated['fase'],
            'volta' => $validated['volta'],
            'c1_id' => $validated['c1_id'],
            'c1_tecnica' => $request->boolean('wo_c1') ? 0 : $validated['c1_tecnica'],
            'c1_ritmo' => $request->boolean('wo_c1') ? 0 : $validated['c1_ritmo'],
            'c1_uniforme' => $request->boolean('wo_c1') ? 0 : $validated['c1_uniforme'],
            'c2_id' => $validated['c2_id'],
            'c2_tecnica' => $request->boolean('wo_c2') ? 0 : $validated['c2_tecnica'],
            'c2_ritmo' => $request->boolean('wo_c2') ? 0 : $validated['c2_ritmo'],
            'c2_uniforme' => $request->boolean('wo_c2') ? 0 : $validated['c2_uniforme'],
            'observacoes_arbitro' => $validated['observacoes_arbitro'] ?? null,
            'user_id' => null,
            'arbitro_id' => $arbitro->id,
        ]);

        return redirect()->route('arbitro.competicao', $competicao->id)
            ->with('success', 'Súmula registrada com sucesso!');
    }

    /**
     * Exibe a tela de súmula de um confronto sorteado (módulo de confrontos).
     */
    public function confronto($id)
    {
        $arbitro = Auth::guard('arbitro')->user();
        $confronto = Confronto::with(['categoria', 'atleta1', 'atleta2'])->findOrFail($id);
        $sumulas = CompSumula::with('arbitro')
            ->where('confronto_id', $confronto->id)
            ->orderBy('volta', 'asc')
            ->get();

        return view('arbitro.confronto', compact('arbitro', 'confronto', 'sumulas'));
    }

    /**
     * Registra uma súmula de confronto pelo árbitro autenticado.
     */
    public function salvarConfrontoSumula(Request $request, $id)
    {
        $arbitro = Auth::guard('arbitro')->user();
        $confronto = Confronto::findOrFail($id);

        $validated = $request->validate([
            'volta' => ['required', 'integer', 'in:1,2'],
            'harmonia' => ['required', 'numeric', 'min:0', 'max:10'],
            'tecnica' => ['required', 'numeric', 'min:0', 'max:10'],
            'volume_jogo' => ['required', 'numeric', 'min:0', 'max:10'],
            'observacoes' => ['nullable', 'string'],
        ]);

        CompSumula::create([
            'confronto_id' => $confronto->id,
            'arbitro_id' => $arbitro->id,
            'volta' => $validated['volta'],
            'harmonia' => $validated['harmonia'],
            'tecnica' => $validated['tecnica'],
            'volume_jogo' => $validated['volume_jogo'],
            'observacoes' => $validated['observacoes'] ?? null,
        ]);

        return redirect()->route('arbitro.confronto', $confronto->id)
            ->with('success', 'Súmula do confronto registrada com sucesso!');
    }
}
