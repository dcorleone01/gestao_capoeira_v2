<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificarNivelAcesso
{
    /**
     * Manipula a requisição e bloqueia níveis não autorizados.
     */
    public function handle(Request $request, Closure $next, ...$niveis)
    {
        // Se o usuário do sistema principal não estiver logado, manda pro login
        if (! Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $usuario = Auth::guard('web')->user();

        // Se o nível do usuário estiver dentro dos níveis permitidos para a rota, ele passa
        if (in_array($usuario->nivel, $niveis)) {
            return $next($request);
        }

        // Se for um aluno tentando acessar algo de Docente/Admin, barra e joga pro Dashboard
        return redirect()->route('dashboard')->with('error', 'Acesso negado: Você não tem permissão para acessar esta página.');
    }
}