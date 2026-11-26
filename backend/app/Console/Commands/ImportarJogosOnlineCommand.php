<?php

namespace App\Console\Commands;

use App\Services\BibliotecaService;
use Illuminate\Console\Command;

class ImportarJogosOnlineCommand extends Command
{
    protected $signature = 'gameshelf:importar-jogos
                            {--fonte=todos : Fonte online (steam, epic ou todos)}
                            {--busca= : Termo de busca opcional}
                            {--limite=8 : Máximo de jogos por fonte}';

    protected $description = 'Importa jogos reais da Steam Store API e Epic Games Store (CheapShark) para o catálogo do GameShelf.';

    public function handle(BibliotecaService $bibliotecaService): int
    {
        $fonte = (string) $this->option('fonte');
        $busca = (string) ($this->option('busca') ?? '');
        $limite = max(1, (int) $this->option('limite'));

        $termoSteam = $busca !== '' ? $busca : 'playstation';

        $this->info("Consultando bibliotecas online (fonte: {$fonte}, limite: {$limite})...");

        $importados = [];

        if ($fonte === 'todos' || $fonte === 'steam') {
            $steamItens = $bibliotecaService->buscarJogosOnline($termoSteam, 'steam', $limite);
            foreach ($steamItens as $item) {
                $jogo = $bibliotecaService->importarJogoOnline($item);
                $importados[] = [$jogo->id, $jogo->nome, $jogo->loja_origem, $jogo->ano_lancamento ?? '-'];
            }
        }

        if ($fonte === 'todos' || $fonte === 'epic') {
            $epicItens = $bibliotecaService->buscarJogosOnline($busca, 'epic', $limite);
            foreach ($epicItens as $item) {
                $jogo = $bibliotecaService->importarJogoOnline($item);
                $importados[] = [$jogo->id, $jogo->nome, $jogo->loja_origem, $jogo->ano_lancamento ?? '-'];
            }
        }

        if (empty($importados)) {
            $this->warn('Nenhum jogo novo retornado pelas APIs externas no momento.');

            return self::SUCCESS;
        }

        $this->table(['ID', 'Jogo', 'Loja', 'Ano'], $importados);
        $this->info('Total processado: ' . count($importados) . ' jogos.');

        return self::SUCCESS;
    }
}
