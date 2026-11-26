<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $usuario = Auth::user();
        if (! $usuario || ! $usuario->ehAdmin()) {
            abort(403, 'Acesso restrito a administradores do GameShelf.');
        }

        return $next($request);
    }
}
