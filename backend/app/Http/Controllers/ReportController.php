<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {
    }

    public function suporte()
    {
        $meusReports = $this->reportService->listarMeusReports((int) Auth::id());

        return view('reports.suporte', compact('meusReports'));
    }

    public function salvarBug(Request $request)
    {
        $dados = $request->validate([
            'cbxTipo' => 'required|in:bug,sugestao',
            'cbxMotivo' => 'required|string|max:120',
            'txtPaginaUrl' => 'nullable|string|max:255',
            'txtDescricao' => 'required|string|min:10|max:2000',
        ], [
            'cbxMotivo.required' => 'Selecione ou informe o assunto do reporte.',
            'txtDescricao.required' => 'Descreva o problema ou sugestão com detalhes.',
            'txtDescricao.min' => 'A descrição deve ter no mínimo 10 caracteres.',
        ]);

        $this->reportService->criarReportBug(
            (int) Auth::id(),
            $dados['cbxTipo'],
            $dados['cbxMotivo'],
            $dados['txtDescricao'],
            $dados['txtPaginaUrl'] ?? null
        );

        return redirect()
            ->route('reports.criar')
            ->with('sucesso', 'Reporte enviado para a equipe administrativa! Obrigado por ajudar a melhorar o GameShelf.');
    }

    public function salvarReportReview(Request $request, int $jogoBibliotecaId)
    {
        $dados = $request->validate([
            'cbxMotivo' => 'required|string|max:120',
            'txtDescricao' => 'required|string|min:5|max:1500',
        ], [
            'cbxMotivo.required' => 'Selecione o motivo da denúncia.',
            'txtDescricao.required' => 'Descreva por que esta review deve ser analisada.',
            'txtDescricao.min' => 'A justificativa deve ter ao menos 5 caracteres.',
        ]);

        $this->reportService->criarReportReview(
            (int) Auth::id(),
            $jogoBibliotecaId,
            $dados['cbxMotivo'],
            $dados['txtDescricao']
        );

        return back()->with('sucesso', 'Denúncia de review enviada! Um administrador irá analisar o conteúdo.');
    }
}
