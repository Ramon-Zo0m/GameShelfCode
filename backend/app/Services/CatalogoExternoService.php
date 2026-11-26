<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class CatalogoExternoService
{
    private function httpClient(): PendingRequest
    {
        $caPath = getenv('TEMP') ? getenv('TEMP') . DIRECTORY_SEPARATOR . 'cacert.pem' : null;
        $options = [];

        if ($caPath && is_file($caPath)) {
            $options['verify'] = $caPath;
        } elseif (! ini_get('curl.cainfo') && ! ini_get('openssl.cafile')) {
            $options['verify'] = false;
        }

        return Http::timeout(8)
            ->withHeaders(['User-Agent' => 'GameShelf/1.0'])
            ->withOptions($options);
    }

    public function buscarNaSteam(string $termo, int $limite = 12): array
    {
        $termoLimpo = trim($termo);
        if ($termoLimpo === '') {
            $termoLimpo = 'action';
        }

        try {
            $resposta = $this->httpClient()->get('https://store.steampowered.com/api/storesearch/', [
                'term' => $termoLimpo,
                'l' => 'portuguese',
                'cc' => 'BR',
            ]);

            if (! $resposta->successful()) {
                Log::warning('Steam Store search retornou HTTP inesperado.', ['status' => $resposta->status()]);

                return [];
            }

            $itens = $resposta->json('items', []);
            if (! is_array($itens)) {
                return [];
            }

            $resultados = [];
            foreach (array_slice($itens, 0, $limite) as $item) {
                $appId = (string) ($item['id'] ?? '');
                $nome = trim((string) ($item['name'] ?? ''));
                if ($appId === '' || $nome === '') {
                    continue;
                }

                $resultados[] = [
                    'nome' => $nome,
                    'capa' => "https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{$appId}/library_600x900_2x.jpg",
                    'capa_fallback' => $item['tiny_image'] ?? "https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{$appId}/header.jpg",
                    'descricao' => null,
                    'ano_lancamento' => null,
                    'desenvolvedora' => null,
                    'genero' => 'Ação',
                    'loja_origem' => 'Steam',
                    'fonte_externa' => 'steam',
                    'external_id' => $appId,
                ];
            }

            return $resultados;
        } catch (Throwable $e) {
            Log::warning('Falha ao consultar Steam Store API.', ['erro' => $e->getMessage()]);

            return [];
        }
    }

    public function obterDetalhesSteam(int $appId): ?array
    {
        try {
            $resposta = $this->httpClient()->get('https://store.steampowered.com/api/appdetails', [
                'appids' => $appId,
                'l' => 'portuguese',
            ]);

            if (! $resposta->successful()) {
                return null;
            }

            $payload = $resposta->json((string) $appId);
            if (! is_array($payload) || empty($payload['success']) || empty($payload['data'])) {
                return null;
            }

            $data = $payload['data'];
            $ano = null;
            $dataLancamento = (string) ($data['release_date']['date'] ?? '');
            if (preg_match('/(19|20)\d{2}/', $dataLancamento, $m)) {
                $ano = (int) $m[0];
            }

            $generoInglesOuPt = (string) ($data['genres'][0]['description'] ?? 'Ação');

            return [
                'nome' => trim((string) ($data['name'] ?? '')),
                'capa' => "https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{$appId}/library_600x900_2x.jpg",
                'capa_fallback' => $data['header_image'] ?? null,
                'descricao' => strip_tags((string) ($data['short_description'] ?? '')),
                'ano_lancamento' => $ano,
                'desenvolvedora' => $data['developers'][0] ?? null,
                'genero' => $this->mapearGenero($generoInglesOuPt),
                'loja_origem' => 'Steam',
                'fonte_externa' => 'steam',
                'external_id' => (string) $appId,
            ];
        } catch (Throwable $e) {
            Log::warning('Falha ao consultar detalhes Steam.', ['appId' => $appId, 'erro' => $e->getMessage()]);

            return null;
        }
    }

    public function buscarNaEpic(string $termo = '', int $limite = 12): array
    {
        $termoLimpo = trim($termo);

        try {
            if ($termoLimpo !== '') {
                $resposta = $this->httpClient()->get('https://www.cheapshark.com/api/1.0/deals', [
                    'storeID' => 25,
                    'title' => $termoLimpo,
                    'pageSize' => $limite,
                ]);
            } else {
                $resposta = $this->httpClient()->get('https://www.cheapshark.com/api/1.0/deals', [
                    'storeID' => 25,
                    'sortBy' => 'Metacritic',
                    'pageSize' => $limite,
                ]);
            }

            if (! $resposta->successful()) {
                Log::warning('CheapShark Epic Games API retornou HTTP inesperado.', ['status' => $resposta->status()]);

                return [];
            }

            $itens = $resposta->json();
            if (! is_array($itens)) {
                return [];
            }

            $resultados = [];
            $vistos = [];

            foreach ($itens as $item) {
                $nome = trim((string) ($item['title'] ?? ''));
                $gameId = (string) ($item['gameID'] ?? '');
                if ($nome === '' || $gameId === '' || isset($vistos[$gameId])) {
                    continue;
                }
                $vistos[$gameId] = true;

                $steamAppId = ! empty($item['steamAppID']) ? (string) $item['steamAppID'] : null;
                $capa = $steamAppId
                    ? "https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{$steamAppId}/library_600x900_2x.jpg"
                    : ($item['thumb'] ?? null);

                $ano = null;
                if (! empty($item['releaseDate']) && is_numeric($item['releaseDate']) && (int) $item['releaseDate'] > 0) {
                    $ano = (int) date('Y', (int) $item['releaseDate']);
                }

                $resultados[] = [
                    'nome' => $nome,
                    'capa' => $capa,
                    'capa_fallback' => $item['thumb'] ?? null,
                    'descricao' => 'Título catalogado diretamente da Epic Games Store via CheapShark.',
                    'ano_lancamento' => $ano,
                    'desenvolvedora' => 'Epic Games Store',
                    'genero' => 'Ação',
                    'loja_origem' => 'Epic Games',
                    'fonte_externa' => 'cheapshark',
                    'external_id' => $gameId,
                ];

                if (count($resultados) >= $limite) {
                    break;
                }
            }

            return $resultados;
        } catch (Throwable $e) {
            Log::warning('Falha ao consultar Epic Games via CheapShark API.', ['erro' => $e->getMessage()]);

            return [];
        }
    }

    private function mapearGenero(string $genero): string
    {
        $normalizado = mb_strtolower(trim($genero));

        return match (true) {
            str_contains($normalizado, 'rpg') || str_contains($normalizado, 'role') => 'RPG',
            str_contains($normalizado, 'adventure') || str_contains($normalizado, 'aventura') => 'Aventura',
            str_contains($normalizado, 'strategy') || str_contains($normalizado, 'estrat') => 'Estratégia',
            str_contains($normalizado, 'simulation') || str_contains($normalizado, 'simul') => 'Simulação',
            str_contains($normalizado, 'racing') || str_contains($normalizado, 'corrida') => 'Corrida',
            str_contains($normalizado, 'sport') || str_contains($normalizado, 'esporte') => 'Esporte',
            str_contains($normalizado, 'indie') => 'Indie',
            str_contains($normalizado, 'horror') || str_contains($normalizado, 'terror') => 'Terror',
            str_contains($normalizado, 'shooter') || str_contains($normalizado, 'fps') => 'FPS',
            str_contains($normalizado, 'fighting') || str_contains($normalizado, 'luta') => 'Luta',
            str_contains($normalizado, 'platform') || str_contains($normalizado, 'plataforma') => 'Plataforma',
            default => 'Ação',
        };
    }
}
