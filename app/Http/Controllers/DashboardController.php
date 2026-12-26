<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Aluno;
use App\Models\Competicao;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();
        $totalFaltas = 0; // Padrão caso não seja aluno

        // 1. Aplica a regra baseada no nível de acesso para as estatísticas
        if ($usuario->nivel === 'admin') {
            $totalAlunos = Aluno::count();
            $totalMestres = User::where('nivel', 'docente')->count();
        } else {
            $totalAlunos = Aluno::where('user_id', $usuario->id)->count();
            $totalMestres = 1; 

            // Se for nível ALUNO (ou se você usa outra lógica, adaptamos aqui), 
            // vamos buscar as faltas dele na tabela de alunos
            if ($usuario->nivel === 'aluno') {
                // Busca o registro de Aluno vinculado a este usuário de login
                // Se sua tabela 'alunos' usa 'user_id' para vincular ao login:
                $alunoRegistro = Aluno::where('user_id', $usuario->id)->first();
                
                // Se no seu banco a coluna de faltas estiver direto na tabela de alunos:
                $totalFaltas = $alunoRegistro ? $alunoRegistro->faltas : 0;

                // OBS: Se as suas faltas vêm de uma tabela dinâmica de chamadas/presenças, 
                // a consulta seria algo como: 
                // $totalFaltas = Presenca::where('aluno_id', $alunoRegistro->id)->where('status', 'Falta')->count();
            }
        }

        $dadosGerais = [
            'totalAlunos' => $totalAlunos,
            'totalMestres' => $totalMestres,
            'proximasGraduacoes' => 0
        ];

        $competicoesAbertas = Competicao::where('status', 'Inscrições Abertas')
            ->orderBy('data_evento', 'asc')
            ->get();

        // Passamos a variável $totalFaltas para a View
        return view('dashboard', compact('dadosGerais', 'competicoesAbertas', 'usuario', 'totalFaltas'));
    }
}