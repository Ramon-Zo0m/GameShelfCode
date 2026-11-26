<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\VerificarAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request) {
            if ($response->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'erro' => 'Sua sessão expirou. Recarregue a página e tente novamente.',
                    ], 419);
                }

                if ($request->is('logout')) {
                    if (Auth::check()) {
                        Auth::logout();
                    }

                    if ($request->hasSession()) {
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                    }

                    return redirect()
                        ->route('login')
                        ->with('sucesso', 'Sessão encerrada. Faça login com a conta desejada.');
                }

                if ($request->hasSession()) {
                    $request->session()->regenerateToken();
                }

                if ($request->is('login')) {
                    return redirect()
                        ->route('login')
                        ->withInput($request->only('txtEmail'))
                        ->with('erro', 'Sua sessão expirou. Tente entrar novamente.');
                }

                return redirect()
                    ->back(fallback: route('inicio'))
                    ->withInput($request->except(['txtSenha', 'txtConfirmarSenha', '_token']))
                    ->with('erro', 'Sua sessão expirou. Por favor, tente novamente.');
            }

            return $response;
        });
    })->create();
