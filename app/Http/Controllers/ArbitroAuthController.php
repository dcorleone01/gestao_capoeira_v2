<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArbitroAuthController extends Controller
{
    /**
     * Exibe o formulário de login exclusivo dos árbitros.
     */
    public function showLoginForm()
    {
        if (Auth::guard('arbitro')->check()) {
            return redirect()->route('arbitro.painel');
        }

        return view('arbitro.login');
    }

    /**
     * Processa a autenticação do árbitro pelo guard exclusivo 'arbitro'.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('arbitro')->attempt($credentials)) {
            $arbitro = Auth::guard('arbitro')->user();

            if (! $arbitro->ativo) {
                Auth::guard('arbitro')->logout();

                return back()->withErrors([
                    'email' => 'Sua conta de árbitro está inativa. Entre em contato com a administração.',
                ])->onlyInput('email');
            }

            // Garante isolamento estrito: encerra qualquer sessão do sistema principal
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }

            $request->session()->regenerate();

            return redirect()->route('arbitro.painel');
        }

        return back()->withErrors([
            'email' => 'As credenciais de árbitro informadas não coincidem com nossos registros.',
        ])->onlyInput('email');
    }

    /**
     * Encerra a sessão do árbitro.
     */
    public function logout(Request $request)
    {
        Auth::guard('arbitro')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('arbitro.login');
    }
}
