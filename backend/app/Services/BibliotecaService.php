<?php

namespace App\Services;

use App\Enums\StatusJogo;
use App\Models\Jogo;
use App\Models\JogoBiblioteca;
use App\Repositories\BibliotecaRepository;
use App\Repositories\GeneroRepository;
use App\Repositories\JogoRepository;
use App\Repositories\PlataformaRepository;
use App\Repositories\UsuarioRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class BibliotecaService
{
    public function __construct(
        private readonly BibliotecaRepository $bibliotecaRepository,
        private readonly PlataformaRepository $plataformaRepository,
        private readonly JogoRepository $jogoRepository,
        private readonly GeneroRepository $generoRepository,
        private readonly CatalogoExternoService $catalogoExternoService,
        private readonly UsuarioRepository $usuarioRepository,
    ) {
    }

    public function buscarPerfilUsuario(int $usuarioId, ?string $pesquisa = null): ?array
    {
        $usuario = $this->usuarioRepository->buscarPorId($usuarioId);
        if (! $usuario) {
            return null;
        }

        $pesquisaLimpa = trim((string) $pesquisa);
        $registroFavorito = $usuario->jogo_favorito_id
            ? $this->bibliotecaRepository->buscarPorJogoEUsuario($usuario->jogo_favorito_id, $usuario->id)
            : null;

        return [
            'usuario' => $usuario,
            'estatisticas' => $this->bibliotecaRepository->buscarEstatisticas($usuario->id),
            'distribuicao' => $this->bibliotecaRepository->buscarDistribuicaoNotasUsuario($usuario->id),
            'jogos' => $this->bibliotecaRepository->listarPorUsuario($usuario->id, ['pesquisa' => $pesquisaLimpa]),
            'reviews' => $this->bibliotecaRepository->listarReviewsPorUsuario($usuario->id),
            'pesquisa' => $pesquisaLimpa,
            'registro_favorito' => $registroFavorito,
        ];
    }

    public function buscarUsuarioComFavorito(int $usuarioId): ?\App\Models\Usuario
    {
        return $this->usuarioRepository->buscarPorId($usuarioId);
    }

    public function listarJogosParaFavorito(int $usuarioId): array
    {
        $jogosEstante = $this->bibliotecaRepository->listarPorUsuario($usuarioId);
        $idsEstante = $jogosEstante->pluck('jogo_id')->all();
        $outrosCatalogo = $this->jogoRepository
            ->listarTodos()
            ->reject(static fn (Jogo $jogo) => in_array($jogo->id, $idsEstante, true))
            ->values();

        return [
            'estante' => $jogosEstante,
            'catalogo' => $outrosCatalogo,
        ];
    }

    public function atualizarPerfilUsuario(int $usuarioId, array $dados): \App\Models\Usuario
    {
        $biografia = trim((string) ($dados['biografia'] ?? ''));
        $jogoFavoritoId = ! empty($dados['jogo_favorito_id']) ? (int) $dados['jogo_favorito_id'] : null;

        $payload = [
            'biografia' => $biografia !== '' ? $biografia : null,
            'jogo_favorito_id' => $jogoFavoritoId,
        ];

        $nome = trim((string) ($dados['nome'] ?? ''));
        if ($nome !== '') {
            $payload['nome'] = $nome;
        }

        return $this->usuarioRepository->atualizarPerfil($usuarioId, $payload);
    }

    public function listarPorUsuario(int $usuarioId, array $filtros = []): Collection
    {
        return $this->bibliotecaRepository->listarPorUsuario($usuarioId, $filtros);
    }

    public function buscarPorId(int $id, int $usuarioId): JogoBiblioteca
    {
        return $this->bibliotecaRepository->buscarPorId($id, $usuarioId);
    }

    public function buscarPorJogoEUsuario(int $jogoId, int $usuarioId): ?JogoBiblioteca
    {
        return $this->bibliotecaRepository->buscarPorJogoEUsuario($jogoId, $usuarioId);
    }

    public function listarGeneros(): Collection
    {
        return $this->generoRepository->listarTodos();
    }

    public function listarPlataformas(): Collection
    {
        return $this->plataformaRepository->listarTodos();
    }

    public function listarCatalogo(array $filtros = [], int $porPagina = 18): LengthAwarePaginator
    {
        return $this->jogoRepository->listarCatalogo($filtros, $porPagina);
    }

    public function buscarJogoCatalogo(int $jogoId): ?Jogo
    {
        return $this->jogoRepository->buscarPorId($jogoId);
    }

    public function listarReviews(array $filtros = [], int $porPagina = 12): LengthAwarePaginator
    {
        return $this->bibliotecaRepository->listarReviews($filtros, $porPagina);
    }

    public function listarReviewsPorJogo(int $jogoId): Collection
    {
        return $this->bibliotecaRepository->listarReviewsPorJogo($jogoId);
    }

    public function reagirReview(int $jogoBibliotecaId, int $usuarioId, string $tipo): array
    {
        return $this->bibliotecaRepository->toggleReacao($jogoBibliotecaId, $usuarioId, $tipo);
    }

    public function estatisticasJogo(int $jogoId): array
    {
        return $this->bibliotecaRepository->estatisticasJogo($jogoId);
    }

    public function buscarJogosParaAdicionar(string $termo = '', ?string $loja = null): array
    {
        $termoLimpo = trim($termo);
        $lojaLimpa = $loja !== null && trim($loja) !== '' ? trim($loja) : null;

        $locais = $this->jogoRepository->buscarParaSelecao($termoLimpo, $lojaLimpa, 12);
        $plataformas = $this->plataformaRepository->listarTodos();

        $resultados = [];
        $nomesVistos = [];

        foreach ($locais as $jogo) {
            $chave = mb_strtolower(trim($jogo->nome));
            $nomesVistos[$chave] = true;

            $resultados[] = [
                'jogo_id' => $jogo->id,
                'nome' => $jogo->nome,
                'capa' => $jogo->capa,
                'descricao' => $jogo->descricao,
                'ano_lancamento' => $jogo->ano_lancamento,
                'desenvolvedora' => $jogo->desenvolvedora,
                'genero_id' => $jogo->genero_id,
                'genero_nome' => $jogo->genero?->nome ?? 'Ação',
                'loja_origem' => $jogo->loja_origem ?? 'Catálogo',
                'fonte_externa' => $jogo->fonte_externa ?? 'curado',
                'external_id' => $jogo->external_id,
                'plataforma_sugerida_id' => $this->sugerirPlataformaId($jogo->loja_origem, $plataformas),
            ];
        }

        if (mb_strlen($termoLimpo) >= 2 && count($resultados) < 10) {
            $online = [];

            if ($lojaLimpa === null || $lojaLimpa === 'Steam') {
                $online = array_merge($online, $this->catalogoExternoService->buscarNaSteam($termoLimpo, 8));
            }

            if ($lojaLimpa === null || $lojaLimpa === 'Epic Games') {
                $online = array_merge($online, $this->catalogoExternoService->buscarNaEpic($termoLimpo, 4));
            }

            foreach ($online as $item) {
                $chave = mb_strtolower(trim((string) ($item['nome'] ?? '')));
                if ($chave === '' || isset($nomesVistos[$chave])) {
                    continue;
                }
                $nomesVistos[$chave] = true;

                $resultados[] = [
                    'jogo_id' => null,
                    'nome' => $item['nome'],
                    'capa' => $item['capa'] ?? $item['capa_fallback'] ?? null,
                    'descricao' => $item['descricao'] ?? null,
                    'ano_lancamento' => $item['ano_lancamento'] ?? null,
                    'desenvolvedora' => $item['desenvolvedora'] ?? null,
                    'genero_id' => null,
                    'genero_nome' => $item['genero'] ?? 'Ação',
                    'loja_origem' => $item['loja_origem'] ?? 'Steam',
                    'fonte_externa' => $item['fonte_externa'] ?? 'steam',
                    'external_id' => $item['external_id'] ?? null,
                    'plataforma_sugerida_id' => $this->sugerirPlataformaId($item['loja_origem'] ?? null, $plataformas),
                ];

                if (count($resultados) >= 16) {
                    break;
                }
            }
        }

        return $resultados;
    }

    public function obterDetalhesParaFormulario(
        ?int $jogoId,
        ?string $fonteExterna,
        ?string $externalId,
        array $fallback = []
    ): array {
        $plataformas = $this->plataformaRepository->listarTodos();

        if ($jogoId) {
            $jogo = $this->jogoRepository->buscarPorId($jogoId);
            if ($jogo) {
                return [
                    'jogo_id' => $jogo->id,
                    'nome' => $jogo->nome,
                    'capa' => $jogo->capa,
                    'descricao' => $jogo->descricao,
                    'ano_lancamento' => $jogo->ano_lancamento,
                    'desenvolvedora' => $jogo->desenvolvedora,
                    'genero_id' => $jogo->genero_id,
                    'genero_nome' => $jogo->genero?->nome ?? 'Ação',
                    'loja_origem' => $jogo->loja_origem ?? 'Catálogo',
                    'fonte_externa' => $jogo->fonte_externa ?? 'curado',
                    'external_id' => $jogo->external_id,
                    'plataforma_sugerida_id' => $this->sugerirPlataformaId($jogo->loja_origem, $plataformas),
                ];
            }
        }

        if ($fonteExterna && $externalId) {
            $existente = $this->jogoRepository->buscarPorFonteEIdExterno($fonteExterna, $externalId);
            if ($existente) {
                return [
                    'jogo_id' => $existente->id,
                    'nome' => $existente->nome,
                    'capa' => $existente->capa,
                    'descricao' => $existente->descricao,
                    'ano_lancamento' => $existente->ano_lancamento,
                    'desenvolvedora' => $existente->desenvolvedora,
                    'genero_id' => $existente->genero_id,
                    'genero_nome' => $existente->genero?->nome ?? 'Ação',
                    'loja_origem' => $existente->loja_origem ?? 'Steam',
                    'fonte_externa' => $existente->fonte_externa,
                    'external_id' => $existente->external_id,
                    'plataforma_sugerida_id' => $this->sugerirPlataformaId($existente->loja_origem, $plataformas),
                ];
            }
        }

        $dados = $fallback;
        if ($fonteExterna === 'steam' && $externalId && is_numeric($externalId)) {
            $detalhesSteam = $this->catalogoExternoService->obterDetalhesSteam((int) $externalId);
            if ($detalhesSteam) {
                $dados = array_merge($dados, array_filter($detalhesSteam, static fn ($v) => $v !== null && $v !== ''));
            }
        }

        $generoNome = (string) ($dados['genero'] ?? $dados['genero_nome'] ?? 'Ação');
        $genero = $this->generoRepository->buscarOuCriarPorNome($generoNome);
        $loja = $dados['loja_origem'] ?? ($fonteExterna === 'cheapshark' ? 'Epic Games' : 'Steam');

        return [
            'jogo_id' => null,
            'nome' => $dados['nome'] ?? '',
            'capa' => $dados['capa'] ?? null,
            'descricao' => $dados['descricao'] ?? null,
            'ano_lancamento' => ! empty($dados['ano_lancamento']) ? (int) $dados['ano_lancamento'] : null,
            'desenvolvedora' => $dados['desenvolvedora'] ?? null,
            'genero_id' => $genero->id,
            'genero_nome' => $genero->nome,
            'loja_origem' => $loja,
            'fonte_externa' => $fonteExterna ?? 'manual',
            'external_id' => $externalId,
            'plataforma_sugerida_id' => $this->sugerirPlataformaId($loja, $plataformas),
        ];
    }

    public function sugerirPlataformaId(?string $lojaOrigem, ?Collection $plataformas = null): ?int
    {
        if (! $lojaOrigem) {
            return null;
        }

        $lista = $plataformas ?? $this->plataformaRepository->listarTodos();
        $alvo = match ($lojaOrigem) {
            'PlayStation 5' => 'PlayStation 5',
            'Steam' => 'Steam (PC)',
            'Epic Games' => 'Epic Games Store (PC)',
            default => $lojaOrigem,
        };

        $match = $lista->first(fn ($p) => mb_strtolower($p->nome) === mb_strtolower($alvo));
        if ($match) {
            return (int) $match->id;
        }

        $parcial = $lista->first(fn ($p) => str_contains(mb_strtolower($p->nome), mb_strtolower($lojaOrigem)));

        return $parcial ? (int) $parcial->id : null;
    }

    public function salvarJogoNaBiblioteca(int $usuarioId, array $dados): JogoBiblioteca
    {
        $jogo = null;

        if (! empty($dados['jogo_id'])) {
            $jogo = $this->jogoRepository->buscarPorId((int) $dados['jogo_id']);
        }

        if (! $jogo && ! empty($dados['fonte_externa']) && ! empty($dados['external_id'])) {
            $jogo = $this->jogoRepository->buscarPorFonteEIdExterno(
                (string) $dados['fonte_externa'],
                (string) $dados['external_id']
            );
        }

        if (! $jogo) {
            $jogo = $this->jogoRepository->buscarPorNome($dados['nome']);
        }

        if (! $jogo) {
            $jogo = $this->jogoRepository->salvar([
                'nome' => trim($dados['nome']),
                'capa' => $dados['capa'] ?? null,
                'descricao' => $dados['descricao'] ?? null,
                'ano_lancamento' => $dados['ano_lancamento'] ?? null,
                'desenvolvedora' => $dados['desenvolvedora'] ?? null,
                'genero_id' => (int) $dados['genero_id'],
                'loja_origem' => $dados['loja_origem'] ?? 'Manual',
                'fonte_externa' => $dados['fonte_externa'] ?? 'manual',
                'external_id' => $dados['external_id'] ?? null,
            ]);
        } else {
            $atualizacoesJogo = array_filter([
                'capa' => $dados['capa'] ?? null,
                'descricao' => $dados['descricao'] ?? null,
                'ano_lancamento' => $dados['ano_lancamento'] ?? null,
                'desenvolvedora' => $dados['desenvolvedora'] ?? null,
            ], static fn ($v) => $v !== null && $v !== '');

            if (! empty($atualizacoesJogo)) {
                $this->jogoRepository->atualizar($jogo, $atualizacoesJogo);
            }
        }

        $status = StatusJogo::fromEntrada($dados['status']);

        $dadosBiblioteca = [
            'usuario_id' => $usuarioId,
            'jogo_id' => $jogo->id,
            'plataforma_id' => (int) $dados['plataforma_id'],
            'status' => $status->value,
            'nota' => isset($dados['nota']) && $dados['nota'] !== '' ? (float) $dados['nota'] : null,
            'horas_jogadas' => isset($dados['horas_jogadas']) && $dados['horas_jogadas'] !== '' ? (int) $dados['horas_jogadas'] : 0,
            'comentario' => $dados['comentario'] ?? null,
            'data_inicio' => $dados['data_inicio'] ?? null,
            'data_conclusao' => $dados['data_conclusao'] ?? null,
        ];

        $existente = $this->bibliotecaRepository->buscarPorJogoEUsuario($jogo->id, $usuarioId);
        if ($existente) {
            return $this->bibliotecaRepository->atualizar($existente->id, $usuarioId, $dadosBiblioteca);
        }

        return $this->bibliotecaRepository->salvar($dadosBiblioteca);
    }

    public function atualizarJogoNaBiblioteca(int $id, int $usuarioId, array $dados): JogoBiblioteca
    {
        $item = $this->bibliotecaRepository->buscarPorId($id, $usuarioId);

        if ($item->jogo) {
            $dadosJogo = [
                'nome' => trim($dados['nome']),
                'genero_id' => (int) $dados['genero_id'],
            ];

            if (array_key_exists('capa', $dados) && $dados['capa'] !== null && $dados['capa'] !== '') {
                $dadosJogo['capa'] = $dados['capa'];
            }
            if (array_key_exists('descricao', $dados)) {
                $dadosJogo['descricao'] = $dados['descricao'];
            }
            if (array_key_exists('ano_lancamento', $dados)) {
                $dadosJogo['ano_lancamento'] = $dados['ano_lancamento'];
            }
            if (array_key_exists('desenvolvedora', $dados)) {
                $dadosJogo['desenvolvedora'] = $dados['desenvolvedora'];
            }

            $this->jogoRepository->atualizar($item->jogo, $dadosJogo);
        }

        $status = StatusJogo::fromEntrada($dados['status']);

        $dadosBiblioteca = [
            'plataforma_id' => (int) $dados['plataforma_id'],
            'status' => $status->value,
            'nota' => isset($dados['nota']) && $dados['nota'] !== '' ? (float) $dados['nota'] : null,
            'horas_jogadas' => isset($dados['horas_jogadas']) && $dados['horas_jogadas'] !== '' ? (int) $dados['horas_jogadas'] : 0,
            'comentario' => $dados['comentario'] ?? null,
            'data_inicio' => $dados['data_inicio'] ?? null,
            'data_conclusao' => $dados['data_conclusao'] ?? null,
        ];

        return $this->bibliotecaRepository->atualizar($id, $usuarioId, $dadosBiblioteca);
    }

    public function deletarJogoDaBiblioteca(int $id, int $usuarioId): bool
    {
        return $this->bibliotecaRepository->deletar($id, $usuarioId);
    }

    public function concluirJogo(int $id, int $usuarioId): JogoBiblioteca
    {
        $item = $this->bibliotecaRepository->buscarPorId($id, $usuarioId);
        $item->concluir();

        Log::info('Jogo marcado como concluído.', [
            'usuario_id' => $usuarioId,
            'jogo_biblioteca_id' => $item->id,
        ]);

        return $item->fresh(['jogo.genero', 'plataforma']);
    }

    public function avaliarJogo(int $id, int $usuarioId, float $nota, string $comentario): JogoBiblioteca
    {
        $item = $this->bibliotecaRepository->buscarPorId($id, $usuarioId);
        $item->avaliar($nota, $comentario);

        Log::info('Jogo avaliado pelo usuário.', [
            'usuario_id' => $usuarioId,
            'jogo_biblioteca_id' => $item->id,
            'nota' => $item->nota,
        ]);

        return $item->fresh(['jogo.genero', 'plataforma']);
    }

    public function buscarJogosOnline(string $termo, string $fonte = 'todos', int $limite = 10): array
    {
        $resultados = [];

        if ($fonte === 'todos' || $fonte === 'steam') {
            $resultados = array_merge($resultados, $this->catalogoExternoService->buscarNaSteam($termo, $limite));
        }

        if ($fonte === 'todos' || $fonte === 'epic') {
            $resultados = array_merge($resultados, $this->catalogoExternoService->buscarNaEpic($termo, $limite));
        }

        return $resultados;
    }

    public function importarJogoOnline(array $dadosExternos): Jogo
    {
        $fonte = (string) ($dadosExternos['fonte_externa'] ?? 'manual');
        $externalId = (string) ($dadosExternos['external_id'] ?? '');

        if ($fonte !== 'manual' && $externalId !== '') {
            $existente = $this->jogoRepository->buscarPorFonteEIdExterno($fonte, $externalId);
            if ($existente) {
                return $existente;
            }
        }

        if ($fonte === 'steam' && is_numeric($externalId)) {
            $detalhes = $this->catalogoExternoService->obterDetalhesSteam((int) $externalId);
            if ($detalhes && ! empty($detalhes['nome'])) {
                $dadosExternos = array_merge($dadosExternos, array_filter($detalhes, static fn ($v) => $v !== null && $v !== ''));
            }
        }

        $nome = trim((string) ($dadosExternos['nome'] ?? ''));
        $existentePorNome = $this->jogoRepository->buscarPorNome($nome);
        if ($existentePorNome) {
            return $existentePorNome;
        }

        $genero = $this->generoRepository->buscarOuCriarPorNome((string) ($dadosExternos['genero'] ?? 'Ação'));

        return $this->jogoRepository->salvar([
            'nome' => $nome,
            'capa' => $dadosExternos['capa'] ?? null,
            'descricao' => $dadosExternos['descricao'] ?? null,
            'ano_lancamento' => ! empty($dadosExternos['ano_lancamento']) ? (int) $dadosExternos['ano_lancamento'] : null,
            'desenvolvedora' => $dadosExternos['desenvolvedora'] ?? null,
            'genero_id' => $genero->id,
            'loja_origem' => $dadosExternos['loja_origem'] ?? 'Steam',
            'fonte_externa' => $fonte,
            'external_id' => $externalId !== '' ? $externalId : null,
        ]);
    }
}
