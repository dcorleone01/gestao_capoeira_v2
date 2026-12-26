<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureArbitroAtivo
{
    /**
     * Garante que apenas árbitros ativos acessem o portal de arbitragem.
     */
    public function handle(Request $request, Closure $next)
    {
        $arbitro = Auth::guard('arbitro')->user();

        if (! $arbitro) {
            return redirect()->route('arbitro.login');
        }

        if (! $arbitro->ativo) {
            Auth::guard('arbitro')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('arbitro.login')->withErrors([
                'email' => 'Sua conta de árbitro está inativa. Entre em contato com a administração.',
            ]);
        }

        return $next($request);
    }
}
