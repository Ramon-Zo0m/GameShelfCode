<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutenticacaoController;
use App\Http\Controllers\BibliotecaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JogoController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'exibirDashboardPublico'])->name('inicio');
Route::get('/explorar', [DashboardController::class, 'exibirExplorar'])->name('explorar');

Route::get('/catalogo', [JogoController::class, 'catalogo'])->name('catalogo.index');
Route::get('/catalogo/{id}', [JogoController::class, 'visualizarCatalogo'])
    ->whereNumber('id')
    ->name('catalogo.visualizar');
Route::get('/reviews', [BibliotecaController::class, 'reviews'])->name('reviews.index');

Route::get('/login', [AutenticacaoController::class, 'formularioLogin'])->name('login');
Route::post('/login', [AutenticacaoController::class, 'autenticar'])->name('login.enviar');
Route::get('/cadastro', [AutenticacaoController::class, 'formularioCadastro'])->name('cadastro');
Route::post('/cadastro', [AutenticacaoController::class, 'cadastrar'])->name('cadastro.enviar');
Route::post('/logout', [AutenticacaoController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'exibirDashboard'])->name('dashboard');

    Route::get('/biblioteca', [BibliotecaController::class, 'index'])->name('biblioteca');

    Route::get('/usuarios/{id}', [BibliotecaController::class, 'visualizarPerfil'])
        ->whereNumber('id')
        ->name('perfis.visualizar');
    Route::get('/perfil/configuracoes', [BibliotecaController::class, 'configurarPerfil'])
        ->name('perfil.configuracoes');
    Route::put('/perfil/configuracoes', [BibliotecaController::class, 'salvarPerfil'])
        ->name('perfil.salvar');

    Route::get('/catalogo/online', [JogoController::class, 'buscarOnline'])->name('catalogo.online');
    Route::post('/catalogo/importar', [JogoController::class, 'importarOnline'])->name('catalogo.importar');

    Route::get('/jogos/novo', [JogoController::class, 'criar'])->name('jogos.criar');
    Route::get('/jogos/buscar', [JogoController::class, 'buscarParaBiblioteca'])->name('jogos.buscar');
    Route::get('/jogos/detalhes-busca', [JogoController::class, 'detalhesParaFormulario'])->name('jogos.detalhes_busca');
    Route::post('/jogos', [JogoController::class, 'salvar'])->name('jogos.salvar');
    Route::get('/jogos/{id}', [JogoController::class, 'buscarPorId'])->name('jogos.visualizar');
    Route::get('/jogos/{id}/editar', [JogoController::class, 'editar'])->name('jogos.editar');
    Route::put('/jogos/{id}', [JogoController::class, 'atualizar'])->name('jogos.atualizar');
    Route::delete('/jogos/{id}', [JogoController::class, 'deletar'])->name('jogos.deletar');

    Route::patch('/jogos/{id}/concluir', [JogoController::class, 'concluir'])->name('jogos.concluir');
    Route::patch('/jogos/{id}/avaliar', [JogoController::class, 'avaliar'])->name('jogos.avaliar');

    Route::get('/suporte', [ReportController::class, 'suporte'])->name('reports.criar');
    Route::post('/reports/bug', [ReportController::class, 'salvarBug'])->name('reports.bug.salvar');
    Route::post('/reports/review/{jogoBibliotecaId}', [ReportController::class, 'salvarReportReview'])->name('reports.review.salvar');

    Route::post('/reviews/{jogoBibliotecaId}/reagir', [BibliotecaController::class, 'reagirReview'])
        ->whereNumber('jogoBibliotecaId')
        ->name('reviews.reagir');

    Route::patch('/notificacoes/ler-todas', [BibliotecaController::class, 'marcarTodasNotificacoesLidas'])
        ->name('notificacoes.ler_todas');
    Route::patch('/notificacoes/{id}/lida', [BibliotecaController::class, 'marcarNotificacaoLida'])
        ->whereNumber('id')
        ->name('notificacoes.lida');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/reports/{id}', [AdminController::class, 'atualizarReport'])->name('admin.reports.atualizar');
    Route::delete('/reviews/{jogoBibliotecaId}', [AdminController::class, 'removerReview'])
        ->whereNumber('jogoBibliotecaId')
        ->name('admin.reviews.remover');
});
