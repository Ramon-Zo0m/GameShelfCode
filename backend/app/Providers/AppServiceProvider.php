<?php

namespace App\Providers;

use App\Models\Notificacao;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.gameshelf');

        View::composer(['layouts.app', 'dashboard.index'], function ($view) {
            if (Auth::check() && Schema::hasTable('notificacoes')) {
                $usuarioId = (int) Auth::id();
                $notificacoes = Notificacao::where('usuario_id', $usuarioId)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(20)
                    ->get();
                $naoLidas = Notificacao::where('usuario_id', $usuarioId)
                    ->whereNull('lida_em')
                    ->count();

                $view->with('notificacoesUsuario', $notificacoes);
                $view->with('notificacoesNaoLidasCount', $naoLidas);
            } else {
                $view->with('notificacoesUsuario', collect());
                $view->with('notificacoesNaoLidasCount', 0);
            }
        });
    }
}
