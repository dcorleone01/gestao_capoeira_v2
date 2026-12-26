<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;

class AlunoController extends Controller
{
    public function index()
    {
        // Se for admin, vê global. Se for docente, vê apenas os dele.
        if (Auth::user()->nivel === 'admin') {
            $alunos = Aluno::with('professor')->orderBy('nome', 'asc')->get();
        } else {
            $alunos = Aluno::where('user_id', Auth::id())->orderBy('nome', 'asc')->get();
        }
        
        return view('alunos.index', compact('alunos'));
    }

    public function create()
    {
        // Puxa os usuários que são docentes para popular o select de vinculação
        $docentes = User::where('nivel', 'docente')->orderBy('name', 'asc')->get();
        return view('alunos.create', compact('docentes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'       => ['required', 'string', 'max:255'],
            'apelido'    => ['nullable', 'string', 'max:255'],
            'nascimento' => ['required', 'date'],
            'celular'    => ['required', 'string', 'max:20'],
            'email'      => ['nullable', 'email', 'max:255'],
            'mae'        => ['required', 'string', 'max:255'],
            'pai'        => ['nullable', 'string', 'max:255'],
            'endereco'   => ['required', 'string', 'max:255'],
            'cidade'     => ['required', 'string', 'max:255'],
            'graduacao'  => ['required', 'string'],
            'local'      => ['required', 'string', 'max:255'],
            'saude'      => ['nullable', 'string'],
            'user_id'    => ['required', 'exists:users,id'], // Garante que o docente selecionado existe
        ]);

        $docenteResponsavel = User::findOrFail($request->user_id);

        Aluno::create([
            'nome'          => $request->nome,
            'apelido'       => $request->apelido,
            'nascimento'    => $request->nascimento,
            'celular'       => $request->celular,
            'email'         => $request->email,
            'mae'           => $request->mae,
            'pai'           => $request->pai,
            'endereco'      => $request->endereco,
            'cidade'        => $request->cidade,
            'graduacao'     => $request->graduacao,
            'local'         => $request->local,
            'saude'         => $request->saude,
            'user_id'       => $docenteResponsavel->id,
            'docente_nome'  => $docenteResponsavel->name,
        ]);

        return redirect()->route('alunos.index')->with('status', 'Aluno cadastrado e vinculado ao docente com sucesso!');
    }

    public function show($id)
    {
        $aluno = Aluno::with('professor')->findOrFail($id);
        return view('alunos.show', compact('aluno'));
    }

    public function edit($id)
    {
        $aluno = Aluno::findOrFail($id);
        $docentes = User::where('nivel', 'docente')->orderBy('name', 'asc')->get();
        
        return view('alunos.edit', compact('aluno', 'docentes'));
    }

    public function update(Request $request, $id)
    {
        $aluno = Aluno::findOrFail($id);

        $request->validate([
            'nome'       => ['required', 'string', 'max:255'],
            'apelido'    => ['nullable', 'string', 'max:255'],
            'nascimento' => ['required', 'date'],
            'celular'    => ['required', 'string', 'max:20'],
            'email'      => ['nullable', 'email', 'max:255'],
            'mae'        => ['required', 'string', 'max:255'],
            'pai'        => ['nullable', 'string', 'max:255'],
            'endereco'   => ['required', 'string', 'max:255'],
            'cidade'     => ['required', 'string', 'max:255'],
            'graduacao'  => ['required', 'string'],
            'local'      => ['required', 'string', 'max:255'],
            'saude'      => ['nullable', 'string'],
            'user_id'    => ['required', 'exists:users,id'],
        ]);

        $docenteResponsavel = User::findOrFail($request->user_id);
        
        $dados = $request->all();
        $dados['docente_nome'] = $docenteResponsavel->name;

        $aluno->update($dados);

        return redirect()->route('alunos.index')->with('status', 'Ficha do aluno e vínculo docente atualizados!');
    }

    public function destroy($id)
    {
        $aluno = Aluno::findOrFail($id);

        try {
            $aluno->delete();
            
            return redirect()->route('alunos.index')->with('status', 'Aluno removido com sucesso.');
            
        } catch (QueryException $e) {
            return redirect()->route('alunos.index')
                ->with('error', 'Este aluno não pode ser deletado pois possui registros vinculados no sistema (como inscrições ou histórico).');
        }
    }

    public function imprimir($id)
    {
        $aluno = Aluno::with('professor')->findOrFail($id);
        return view('alunos.print', compact('aluno'));
    }
}