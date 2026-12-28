<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        // CORREÇÃO: Sintaxe correta para registrar aliases no Laravel 11
        $middleware->alias([
            'nivel' => \App\Http\Middleware\VerificarNivelAcesso::class,
            'arbitro.ativo' => \App\Http\Middleware\EnsureArbitroAtivo::class,
        ]);

        // Redireciona visitantes não autenticados para o login apropriado (Árbitro vs Sistema)
        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('arbitro') || $request->is('arbitro/*')) {
                return route('arbitro.login');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();