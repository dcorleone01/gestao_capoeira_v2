<?php

namespace App\Http\Controllers\Competicao;

use App\Http\Controllers\Controller;
use App\Models\Competicao\Atleta;
use App\Models\Competicao\Inscricao;
use App\Models\Competicao\Confronto;
use Illuminate\Http\Request;

class SorteioController extends Controller
{
    public function gerar($categoria_id)
    {
        // 1. Busca todas as inscrições da categoria e traz os dados dos atletas
        $inscricoes = Inscricao::where('categoria_id', $categoria_id)
            ->with('atleta')
            ->get()
            ->shuffle(); // Embaralha para o sorteio

        $atletas = $inscricoes->pluck('atleta');
        $confrontosCriados = [];

        // 2. Algoritmo de pareamento evitando mesma entidade (CTS)
        while ($atletas->count() >= 2) {
            $atleta1 = $atletas->shift(); // Pega o primeiro atleta
            $parceiroEncontrado = false;

            // Tenta encontrar um adversário de outra entidade (CTS)
            foreach ($atletas as $index => $candidato) {
                if ($candidato->cts_origem !== $atleta1->cts_origem) {
                    $atleta2 = $candidato;
                    $atletas->forget($index); // Remove o adversário da lista de disponíveis
                    $parceiroEncontrado = true;
                    break;
                }
            }

            // Se não encontrou de outra entidade, pega o próximo da lista (exceção por falta de opções)
            if (!$parceiroEncontrado) {
                $atleta2 = $atletas->shift();
            }

            // 3. Salva o confronto na tabela isolada
            Confronto::create([
                'categoria_id' => $categoria_id,
                'c1_id' => $atleta1->id,
                'c2_id' => $atleta2->id,
                'fase' => 'Eliminatória'
            ]);
        }

        return redirect()->back()->with('success', 'Sorteio realizado com sucesso, respeitando as diretrizes do regulamento!');
    }
}