<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\Arbitro;
use App\Models\DiarioAula;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // Métricas focadas na gestão acadêmica e de cadastros
        $totalAlunos = Aluno::count();
        $totalDocentes = User::where('nivel', 'docente')->count();
        $totalDiarios = DiarioAula::count();
        $totalArbitros = Arbitro::count();

        return view('admin.dashboard', compact('totalAlunos', 'totalDocentes', 'totalDiarios', 'totalArbitros'));
    }
}