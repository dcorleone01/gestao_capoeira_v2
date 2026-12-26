<?php

namespace App\Http\Controllers;

use App\Models\Arbitro;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ArbitroController extends Controller
{
    /**
     * Lista todos os árbitros cadastrados na tabela própria.
     */
    public function index()
    {
        $arbitros = Arbitro::orderBy('nome', 'asc')->get();

        return view('arbitros.index', compact('arbitros'));
    }

    /**
     * Exibe o formulário de cadastro de árbitro.
     */
    public function create()
    {
        return view('arbitros.create');
    }

    /**
     * Salva um novo árbitro com suas próprias credenciais de login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'apelido' => ['nullable', 'string', 'max:255'],
            'cpf' => ['nullable', 'string', 'max:20'],
            'celular' => ['nullable', 'string', 'max:20'],
            'graduacao' => ['nullable', 'string', 'max:100'],
            'unidade_origem' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:arbitros,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'ativo' => ['required', 'boolean'],
            'observacoes' => ['nullable', 'string'],
        ], [
            'email.unique' => 'Este e-mail já está cadastrado para outro árbitro.',
            'password.confirmed' => 'As senhas informadas não coincidem.',
        ]);

        Arbitro::create([
            'nome' => $validated['nome'],
            'apelido' => $validated['apelido'] ?? null,
            'cpf' => $validated['cpf'] ?? null,
            'celular' => $validated['celular'] ?? null,
            'graduacao' => $validated['graduacao'] ?? null,
            'unidade_origem' => $validated['unidade_origem'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'ativo' => (bool) $validated['ativo'],
            'observacoes' => $validated['observacoes'] ?? null,
        ]);

        return redirect()->route('arbitros.index')->with('status', 'Árbitro cadastrado com sucesso!');
    }

    /**
     * Exibe a ficha detalhada do árbitro.
     */
    public function show($id)
    {
        $arbitro = Arbitro::findOrFail($id);

        return view('arbitros.show', compact('arbitro'));
    }

    /**
     * Exibe o formulário de edição do árbitro.
     */
    public function edit($id)
    {
        $arbitro = Arbitro::findOrFail($id);

        return view('arbitros.edit', compact('arbitro'));
    }

    /**
     * Atualiza os dados e credenciais de login do árbitro.
     */
    public function update(Request $request, $id)
    {
        $arbitro = Arbitro::findOrFail($id);

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'apelido' => ['nullable', 'string', 'max:255'],
            'cpf' => ['nullable', 'string', 'max:20'],
            'celular' => ['nullable', 'string', 'max:20'],
            'graduacao' => ['nullable', 'string', 'max:100'],
            'unidade_origem' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:arbitros,email,'.$arbitro->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'ativo' => ['required', 'boolean'],
            'observacoes' => ['nullable', 'string'],
        ], [
            'email.unique' => 'Este e-mail já está cadastrado para outro árbitro.',
            'password.confirmed' => 'As senhas informadas não coincidem.',
        ]);

        $arbitro->nome = $validated['nome'];
        $arbitro->apelido = $validated['apelido'] ?? null;
        $arbitro->cpf = $validated['cpf'] ?? null;
        $arbitro->celular = $validated['celular'] ?? null;
        $arbitro->graduacao = $validated['graduacao'] ?? null;
        $arbitro->unidade_origem = $validated['unidade_origem'] ?? null;
        $arbitro->email = $validated['email'];
        $arbitro->ativo = (bool) $validated['ativo'];
        $arbitro->observacoes = $validated['observacoes'] ?? null;

        if ($request->filled('password')) {
            $arbitro->password = Hash::make($validated['password']);
        }

        $arbitro->save();

        return redirect()->route('arbitros.index')->with('status', 'Dados do árbitro atualizados com sucesso!');
    }

    /**
     * Remove o árbitro do sistema.
     */
    public function destroy($id)
    {
        $arbitro = Arbitro::findOrFail($id);

        try {
            $arbitro->delete();

            return redirect()->route('arbitros.index')->with('status', 'Árbitro removido com sucesso!');
        } catch (QueryException $e) {
            return redirect()->route('arbitros.index')
                ->with('error', 'Este árbitro não pode ser excluído pois possui registros vinculados.');
        }
    }
}
