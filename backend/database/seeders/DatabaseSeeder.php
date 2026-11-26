<?php

namespace Database\Seeders;

use App\Enums\StatusJogo;
use App\Models\Genero;
use App\Models\Jogo;
use App\Models\JogoBiblioteca;
use App\Models\Plataforma;
use App\Models\Report;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $generosSeed = [
            ['nome' => 'Ação', 'descricao' => 'Jogos focados em combate dinâmico, reflexos rápidos e desafios intensos.'],
            ['nome' => 'Aventura', 'descricao' => 'Experiências centradas em exploração, narrativa e resolução de enigmas.'],
            ['nome' => 'RPG', 'descricao' => 'Jogos de interpretação com evolução de personagem, atributos e escolhas.'],
            ['nome' => 'FPS', 'descricao' => 'Tiro em primeira pessoa com foco em precisão e ação tática.'],
            ['nome' => 'Estratégia', 'descricao' => 'Planejamento tático, gerenciamento de recursos e decisões de longo prazo.'],
            ['nome' => 'Corrida', 'descricao' => 'Simuladores e arcades de automobilismo e velocidade.'],
            ['nome' => 'Esporte', 'descricao' => 'Competições esportivas digitais e ligas competitivas.'],
            ['nome' => 'Terror', 'descricao' => 'Sobrevivência, suspense psicológico e atmosferas sombrias.'],
            ['nome' => 'Simulação', 'descricao' => 'Sistemas que recriam atividades cotidianas, construção e gestão.'],
            ['nome' => 'Indie', 'descricao' => 'Produções independentes com propostas criativas e autorais.'],
            ['nome' => 'Plataforma', 'descricao' => 'Desafios de precisão, saltos e exploração de fases.'],
            ['nome' => 'Luta', 'descricao' => 'Combates 1v1 ou em equipe com domínio de golpes e combos.'],
        ];

        $generos = [];
        foreach ($generosSeed as $g) {
            $generos[$g['nome']] = Genero::updateOrCreate(
                ['nome' => $g['nome']],
                ['descricao' => $g['descricao']]
            );
        }

        $plataformasSeed = [
            ['nome' => 'PlayStation 5', 'fabricante' => 'Sony Interactive Entertainment'],
            ['nome' => 'Steam (PC)', 'fabricante' => 'Valve Corporation'],
            ['nome' => 'Epic Games Store (PC)', 'fabricante' => 'Epic Games'],
            ['nome' => 'PlayStation 4', 'fabricante' => 'Sony Interactive Entertainment'],
            ['nome' => 'PlayStation 2', 'fabricante' => 'Sony Computer Entertainment'],
            ['nome' => 'Xbox Series X/S', 'fabricante' => 'Microsoft Gaming'],
            ['nome' => 'Nintendo Switch', 'fabricante' => 'Nintendo'],
            ['nome' => 'Super Nintendo (SNES)', 'fabricante' => 'Nintendo'],
            ['nome' => 'Game Boy', 'fabricante' => 'Nintendo'],
            ['nome' => 'PC', 'fabricante' => 'Multiplataforma'],
        ];

        $plataformas = [];
        foreach ($plataformasSeed as $p) {
            $plataformas[$p['nome']] = Plataforma::updateOrCreate(
                ['nome' => $p['nome']],
                ['fabricante' => $p['fabricante']]
            );
        }

        $capaSteam = static fn (int $appId): string => "https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/{$appId}/library_600x900_2x.jpg";

        $jogosReais = [
            ['nome' => 'God of War Ragnarök', 'genero' => 'Ação', 'ano' => 2022, 'dev' => 'Santa Monica Studio', 'loja' => 'PlayStation 5', 'ext' => '2322010', 'capa' => $capaSteam(2322010), 'desc' => 'Kratos e Atreus enfrentam o fim dos tempos nórdico em uma jornada épica pelos Nove Reinos.'],
            ['nome' => "Marvel's Spider-Man Remastered", 'genero' => 'Ação', 'ano' => 2022, 'dev' => 'Insomniac Games', 'loja' => 'PlayStation 5', 'ext' => '1817070', 'capa' => $capaSteam(1817070), 'desc' => 'Peter Parker protege a Nova York da Marvel contra vilões icônicos com acrobacias e combate fluido.'],
            ['nome' => "Marvel's Spider-Man: Miles Morales", 'genero' => 'Ação', 'ano' => 2020, 'dev' => 'Insomniac Games', 'loja' => 'PlayStation 5', 'ext' => '1817190', 'capa' => $capaSteam(1817190), 'desc' => 'Miles Morales descobre novos poderes bioelétricos para defender o Harlem em plena crise energética.'],
            ['nome' => 'Horizon Forbidden West', 'genero' => 'RPG', 'ano' => 2022, 'dev' => 'Guerrilla Games', 'loja' => 'PlayStation 5', 'ext' => '2420110', 'capa' => $capaSteam(2420110), 'desc' => 'Aloy explora o Oeste Proibido repleto de máquinas colossais e tribos misteriosas.'],
            ['nome' => 'The Last of Us Part I', 'genero' => 'Aventura', 'ano' => 2022, 'dev' => 'Naughty Dog', 'loja' => 'PlayStation 5', 'ext' => '1888930', 'capa' => $capaSteam(1888930), 'desc' => 'Joel e Ellie atravessam os Estados Unidos pós-pandemia em uma narrativa emocionante e brutal.'],
            ['nome' => "Ghost of Tsushima DIRECTOR'S CUT", 'genero' => 'Ação', 'ano' => 2021, 'dev' => 'Sucker Punch Productions', 'loja' => 'PlayStation 5', 'ext' => '2215430', 'capa' => $capaSteam(2215430), 'desc' => 'Jin Sakai abandona tradições samurais para libertar a ilha de Tsushima da invasão mongol.'],
            ['nome' => 'Returnal', 'genero' => 'Ação', 'ano' => 2021, 'dev' => 'Housemarque', 'loja' => 'PlayStation 5', 'ext' => '1649240', 'capa' => $capaSteam(1649240), 'desc' => 'Selene fica presa em um ciclo temporal em um planeta alienígena hostil neste roguelike intenso.'],
            ['nome' => 'Ratchet & Clank: Rift Apart', 'genero' => 'Plataforma', 'ano' => 2021, 'dev' => 'Insomniac Games', 'loja' => 'PlayStation 5', 'ext' => '1895880', 'capa' => $capaSteam(1895880), 'desc' => 'Salte instantaneamente entre dimensões com Ratchet, Clank e Rivet contra o Dr. Nefarious.'],
            ['nome' => 'Helldivers 2', 'genero' => 'FPS', 'ano' => 2024, 'dev' => 'Arrowhead Game Studios', 'loja' => 'PlayStation 5', 'ext' => '553850', 'capa' => $capaSteam(553850), 'desc' => 'Esquadrões cooperativos defendem a Superterra contra hordas alienígenas pela galáxia.'],
            ['nome' => 'Final Fantasy VII Remake Intergrade', 'genero' => 'RPG', 'ano' => 2021, 'dev' => 'Square Enix', 'loja' => 'PlayStation 5', 'ext' => '1462040', 'capa' => $capaSteam(1462040), 'desc' => 'Reimaginação cinematográfica de Midgar acompanhando Cloud Strife e a Avalanche.'],
            ['nome' => 'Stellar Blade', 'genero' => 'Ação', 'ano' => 2024, 'dev' => 'SHIFT UP Corporation', 'loja' => 'PlayStation 5', 'ext' => '3489700', 'capa' => $capaSteam(3489700), 'desc' => 'EVE luta para recuperar a Terra devastada dos Naytibas com combate de precisão.'],
            ['nome' => 'Gran Turismo 7', 'genero' => 'Corrida', 'ano' => 2022, 'dev' => 'Polyphony Digital', 'loja' => 'PlayStation 5', 'ext' => 'gt7-ps5', 'capa' => 'https://upload.wikimedia.org/wikipedia/en/1/14/Gran_Turismo_7_cover_art.jpg', 'desc' => 'O simulador definitivo de direção com centenas de carros históricos e circuitos reais.'],
            ['nome' => "Demon's Souls", 'genero' => 'RPG', 'ano' => 2020, 'dev' => 'Bluepoint Games', 'loja' => 'PlayStation 5', 'ext' => 'demons-souls-ps5', 'capa' => 'https://upload.wikimedia.org/wikipedia/en/1/11/Demons_Souls_remake_cover_art.jpg', 'desc' => 'Remake completo do clássico que originou o gênero soulslike no reino sombrio de Boletaria.'],
            ['nome' => 'Astro Bot', 'genero' => 'Plataforma', 'ano' => 2024, 'dev' => 'Team ASOBI', 'loja' => 'PlayStation 5', 'ext' => 'astro-bot-ps5', 'capa' => 'https://upload.wikimedia.org/wikipedia/en/a/a9/Astro_Bot_cover_art.jpg', 'desc' => 'Aventura de plataforma celebrando 30 anos de história PlayStation em mais de 50 planetas.'],

            ['nome' => 'Elden Ring', 'genero' => 'RPG', 'ano' => 2022, 'dev' => 'FromSoftware', 'loja' => 'Steam', 'ext' => '1245620', 'capa' => $capaSteam(1245620), 'desc' => 'RPG de ação e mundo aberto criado por Hidetaka Miyazaki e George R. R. Martin nas Terras Intermédias.'],
            ['nome' => "Baldur's Gate 3", 'genero' => 'RPG', 'ano' => 2023, 'dev' => 'Larian Studios', 'loja' => 'Steam', 'ext' => '1086940', 'capa' => $capaSteam(1086940), 'desc' => 'RPG tático baseado em Dungeons & Dragons com liberdade narrativa e combates em turnos.'],
            ['nome' => 'Cyberpunk 2077', 'genero' => 'RPG', 'ano' => 2020, 'dev' => 'CD PROJEKT RED', 'loja' => 'Steam', 'ext' => '1091500', 'capa' => $capaSteam(1091500), 'desc' => 'Assuma o papel do mercenário V nas ruas futuristas e perigosas de Night City.'],
            ['nome' => 'Red Dead Redemption 2', 'genero' => 'Aventura', 'ano' => 2019, 'dev' => 'Rockstar Games', 'loja' => 'Steam', 'ext' => '1174180', 'capa' => $capaSteam(1174180), 'desc' => 'Arthur Morgan e a gangue Van der Linde tentam sobreviver no crepúsculo do Velho Oeste americano.'],
            ['nome' => 'The Witcher 3: Wild Hunt', 'genero' => 'RPG', 'ano' => 2015, 'dev' => 'CD PROJEKT RED', 'loja' => 'Steam', 'ext' => '292030', 'capa' => $capaSteam(292030), 'desc' => 'Geralt de Rívia parte em busca de Ciri por reinos devastados pela guerra e monstros.'],
            ['nome' => 'Hollow Knight', 'genero' => 'Indie', 'ano' => 2017, 'dev' => 'Team Cherry', 'loja' => 'Steam', 'ext' => '367520', 'capa' => $capaSteam(367520), 'desc' => 'Metroidvania desenhado à mão nas profundezas do reino em ruínas de Hallownest.'],
            ['nome' => 'Hades', 'genero' => 'Indie', 'ano' => 2020, 'dev' => 'Supergiant Games', 'loja' => 'Steam', 'ext' => '1145360', 'capa' => $capaSteam(1145360), 'desc' => 'Desafie o deus dos mortos como Zagreu para escapar do Submundo grego.'],
            ['nome' => 'Stardew Valley', 'genero' => 'Simulação', 'ano' => 2016, 'dev' => 'ConcernedApe', 'loja' => 'Steam', 'ext' => '413150', 'capa' => $capaSteam(413150), 'desc' => 'Restaure a antiga fazenda do seu avô, cultive plantações e faça amizades na Vila Pelicanos.'],
            ['nome' => 'Counter-Strike 2', 'genero' => 'FPS', 'ano' => 2023, 'dev' => 'Valve', 'loja' => 'Steam', 'ext' => '730', 'capa' => $capaSteam(730), 'desc' => 'O maior FPS tático competitivo do mundo reconstruído no motor Source 2.'],
            ['nome' => 'Portal 2', 'genero' => 'Aventura', 'ano' => 2011, 'dev' => 'Valve', 'loja' => 'Steam', 'ext' => '620', 'capa' => $capaSteam(620), 'desc' => 'Quebra-cabeças geniais com portais espaciais e humor ácido na Aperture Science.'],
            ['nome' => 'Resident Evil 4', 'genero' => 'Terror', 'ano' => 2023, 'dev' => 'CAPCOM', 'loja' => 'Steam', 'ext' => '2050650', 'capa' => $capaSteam(2050650), 'desc' => 'Leon S. Kennedy resgata Ashley em uma vila europeia tomada pelos Los Illuminados.'],
            ['nome' => 'Dark Souls III', 'genero' => 'RPG', 'ano' => 2016, 'dev' => 'FromSoftware', 'loja' => 'Steam', 'ext' => '374320', 'capa' => $capaSteam(374320), 'desc' => 'Enfrente os Senhores das Cinzas em batalhas desafiadoras pelo reino de Lothric.'],
            ['nome' => 'Sekiro: Shadows Die Twice', 'genero' => 'Ação', 'ano' => 2019, 'dev' => 'FromSoftware', 'loja' => 'Steam', 'ext' => '814380', 'capa' => $capaSteam(814380), 'desc' => 'Combate de espada cirúrgico no Japão do período Sengoku com o Lobo de Um Braço Só.'],
            ['nome' => 'Terraria', 'genero' => 'Indie', 'ano' => 2011, 'dev' => 'Re-Logic', 'loja' => 'Steam', 'ext' => '105600', 'capa' => $capaSteam(105600), 'desc' => 'Cave, lute, explore e construa mundos 2D repletos de chefes e segredos.'],
            ['nome' => 'Persona 5 Royal', 'genero' => 'RPG', 'ano' => 2022, 'dev' => 'ATLUS', 'loja' => 'Steam', 'ext' => '1687950', 'capa' => $capaSteam(1687950), 'desc' => 'Lidere os Ladrões Fantasmas por Tóquio unindo vida escolar e exploração do Metaverso.'],
            ['nome' => 'Black Myth: Wukong', 'genero' => 'Ação', 'ano' => 2024, 'dev' => 'Game Science', 'loja' => 'Steam', 'ext' => '2358720', 'capa' => $capaSteam(2358720), 'desc' => 'RPG de ação inspirado na mitologia chinesa de Jornada ao Oeste.'],

            ['nome' => 'Alan Wake 2', 'genero' => 'Terror', 'ano' => 2023, 'dev' => 'Remedy Entertainment', 'loja' => 'Epic Games', 'ext' => 'alan-wake-2-epic', 'capa' => 'https://cdn1.epicgames.com/offer/c4763f236d08423eb47b4c3008779c84/EGS_AlanWake2_RemedyEntertainment_S2_1200x1600-c7c8091ddac0f9669c8e5905bca88aaa', 'desc' => 'Suspense psicológico com duas histórias interligadas entre Bright Falls e o Lugar Obscuro.'],
            ['nome' => 'Fortnite', 'genero' => 'FPS', 'ano' => 2017, 'dev' => 'Epic Games', 'loja' => 'Epic Games', 'ext' => 'fortnite-epic', 'capa' => 'https://upload.wikimedia.org/wikipedia/en/a/ae/Fortnite_Save_The_World.jpg', 'desc' => 'Battle Royale, Zero Construção, LEGO Fortnite e experiências criativas da Epic Games.'],
            ['nome' => 'Rocket League', 'genero' => 'Esporte', 'ano' => 2015, 'dev' => 'Psyonix', 'loja' => 'Epic Games', 'ext' => '252950', 'capa' => $capaSteam(252950), 'desc' => 'Futebol arcade em alta velocidade com carros acrobáticos movidos a foguete.'],
            ['nome' => 'Grand Theft Auto V', 'genero' => 'Ação', 'ano' => 2015, 'dev' => 'Rockstar North', 'loja' => 'Epic Games', 'ext' => '271590', 'capa' => $capaSteam(271590), 'desc' => 'História entrelaçada de Michael, Franklin e Trevor em Los Santos.'],
            ['nome' => 'Control Ultimate Edition', 'genero' => 'Ação', 'ano' => 2019, 'dev' => 'Remedy Entertainment', 'loja' => 'Epic Games', 'ext' => '870780', 'capa' => $capaSteam(870780), 'desc' => 'Jesse Faden assume o Departamento Federal de Controle usando poderes telecinéticos.'],
            ['nome' => 'Kingdom Hearts HD 1.5+2.5 ReMIX', 'genero' => 'RPG', 'ano' => 2021, 'dev' => 'Square Enix', 'loja' => 'Epic Games', 'ext' => '2552430', 'capa' => $capaSteam(2552430), 'desc' => 'Coletânea clássica reunindo Sora, Donald e Pateta pelos mundos da Disney e Final Fantasy.'],
            ['nome' => 'Fall Guys', 'genero' => 'Plataforma', 'ano' => 2020, 'dev' => 'Mediatonic', 'loja' => 'Epic Games', 'ext' => '1097150', 'capa' => $capaSteam(1097150), 'desc' => 'Gincana caótica multiplayer com obstáculos coloridos até restar um campeão.'],
            ['nome' => "Assassin's Creed Mirage", 'genero' => 'Aventura', 'ano' => 2023, 'dev' => 'Ubisoft Bordeaux', 'loja' => 'Epic Games', 'ext' => '3035570', 'capa' => $capaSteam(3035570), 'desc' => 'Basim se torna um Mestre Assassino nas ruas vibrantes da Bagdá do século IX.'],
            ['nome' => 'Dead by Daylight', 'genero' => 'Terror', 'ano' => 2016, 'dev' => 'Behaviour Interactive', 'loja' => 'Epic Games', 'ext' => '381210', 'capa' => $capaSteam(381210), 'desc' => 'Terror assimétrico 4v1 onde sobreviventes tentam escapar de um assassino implacável.'],
            ['nome' => 'Rise of the Tomb Raider', 'genero' => 'Aventura', 'ano' => 2016, 'dev' => 'Crystal Dynamics', 'loja' => 'Epic Games', 'ext' => '391220', 'capa' => $capaSteam(391220), 'desc' => 'Lara Croft busca o segredo da imortalidade em tumbas congeladas da Sibéria.'],
            ['nome' => 'Borderlands 3', 'genero' => 'FPS', 'ano' => 2019, 'dev' => 'Gearbox Software', 'loja' => 'Epic Games', 'ext' => '397540', 'capa' => $capaSteam(397540), 'desc' => 'Looter-shooter explosivo com bilhões de armas e humor irreverente pelos planetas.'],
            ['nome' => 'Sifu', 'genero' => 'Luta', 'ano' => 2022, 'dev' => 'Sloclap', 'loja' => 'Epic Games', 'ext' => '2138710', 'capa' => $capaSteam(2138710), 'desc' => 'Artes marciais Pak Mei com mecânica única de envelhecimento a cada derrota.'],
        ];

        $jogosMap = [];
        foreach ($jogosReais as $item) {
            $genero = $generos[$item['genero']] ?? $generos['Ação'];

            $jogosMap[$item['nome']] = Jogo::updateOrCreate(
                ['nome' => $item['nome']],
                [
                    'capa' => $item['capa'],
                    'descricao' => $item['desc'],
                    'ano_lancamento' => $item['ano'],
                    'desenvolvedora' => $item['dev'],
                    'genero_id' => $genero->id,
                    'loja_origem' => $item['loja'],
                    'fonte_externa' => 'curado',
                    'external_id' => $item['ext'],
                ]
            );
        }

        $usuariosSeed = [
            'teste@gameshelf.com' => ['nome' => 'Usuário Teste', 'data' => '2026-01-10'],
            'ramon@gameshelf.com' => ['nome' => 'Ramon Gamer', 'data' => '2026-02-01'],
            'lucas@gameshelf.com' => ['nome' => 'Lucas Retro', 'data' => '2026-02-14'],
            'mariana@gameshelf.com' => ['nome' => 'Mariana RPG', 'data' => '2026-03-03'],
            'pedro@gameshelf.com' => ['nome' => 'Pedro Souls', 'data' => '2026-03-19'],
        ];

        $usuarios = [];
        foreach ($usuariosSeed as $email => $info) {
            $usuarios[$email] = Usuario::updateOrCreate(
                ['email' => $email],
                [
                    'nome' => $info['nome'],
                    'senha' => Hash::make('12345678'),
                    'data_cadastro' => $info['data'],
                ]
            );
        }

        $registrosPorUsuario = [
            'teste@gameshelf.com' => [
                ['Elden Ring', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 132, 'Exploração inigualável e chefes memoráveis nas Terras Intermédias. Cada área secreta recompensa a curiosidade.', '2025-02-01', '2025-04-12'],
                ['God of War Ragnarök', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 48, 'Combate visceral no DualSense e fechamento emocionante da saga nórdica entre pai e filho.', '2025-05-03', '2025-05-29'],
                ["Baldur's Gate 3", 'Steam (PC)', StatusJogo::JOGANDO, 9.7, 76, 'Cada diálogo abre um caminho diferente. Liberdade absurda nas escolhas e combates táticos.', '2026-01-15', null],
                ['Alan Wake 2', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 9.2, 19, 'Direção de arte cinematográfica e atmosfera de terror psicológico impecável da Remedy.', '2026-02-10', null],
                ["Ghost of Tsushima DIRECTOR'S CUT", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.4, 54, 'Modo Kurosawa e duelos de katana inesquecíveis. Visual de tirar o fôlego.', '2024-09-01', '2024-10-05'],
                ['Cyberpunk 2077', 'Steam (PC)', StatusJogo::QUERO_JOGAR, null, 0, null, null, null],
                ['Astro Bot', 'PlayStation 5', StatusJogo::QUERO_JOGAR, null, 0, null, null, null],
                ['Rocket League', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 8.5, 42, 'Partidas rápidas competitivas com amigos — impossível jogar só uma.', '2025-08-01', null],
                ['Hollow Knight', 'Nintendo Switch', StatusJogo::CONCLUIDO, 9.6, 44, 'Trilha sonora melancólica e level design perfeito em Hallownest.', '2024-03-10', '2024-04-02'],
                ['Stardew Valley', 'Steam (PC)', StatusJogo::ABANDONADO, 7.5, 14, 'Muito relaxante, mas acabei pausando para focar nos RPGs maiores da lista.', '2024-11-01', null],
            ],
            'ramon@gameshelf.com' => [
                ['Resident Evil 4', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 28, 'Remake exemplar: manteve a tensão do clássico de PS2 com jogabilidade moderna.', '2025-07-02', '2025-07-18'],
                ['Sifu', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 8.8, 11, 'Sistema de parry muito técnico e satisfatório; o Museu é uma obra de arte.', '2026-01-20', null],
                ['Counter-Strike 2', 'Steam (PC)', StatusJogo::JOGANDO, 8.0, 210, 'Competitivo diário na Steam com o esquadrão.', '2024-01-05', null],
                ['Grand Theft Auto V', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.0, 65, 'Campanha cinematográfica com ritmo excelente do início ao fim.', '2024-05-12', '2024-06-30'],
                ['Elden Ring', 'PlayStation 5', StatusJogo::CONCLUIDO, 10.0, 145, 'O ápice da FromSoftware. Margit e Malenia são lutas que ficam marcadas para sempre.', '2024-02-10', '2024-05-01'],
                ['Astro Bot', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.6, 18, 'Pura alegria em forma de plataforma 3D. Uso criativo do DualSense em todas as fases.', '2025-09-10', '2025-09-22'],
            ],
            'lucas@gameshelf.com' => [
                ['God of War Ragnarök', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.0, 52, 'A expansão Valhalla gratuita fecha perfeitamente o arco do Kratos.', '2025-01-04', '2025-02-11'],
                ['Gran Turismo 7', 'PlayStation 5', StatusJogo::JOGANDO, 8.9, 64, 'Física excelente e coleção histórica de carros japoneses dos anos 90.', '2025-03-01', null],
                ['Hades', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 70, 'Cada tentativa traz diálogos novos. Combate rápido e trilha sonora viciante.', '2024-08-12', '2024-10-03'],
                ['Portal 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 16, 'Roteiro brilhante, GLaDOS e Wheatley são impagáveis.', '2023-11-05', '2023-11-12'],
                ['Control Ultimate Edition', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.7, 22, 'Poderes telecinéticos muito divertidos e arquitetura brutalista incrível na Casa Mais Antiga.', '2025-04-02', '2025-04-19'],
                ['Alan Wake 2', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.4, 24, 'O capítulo musical "Herald of Darkness" já entrou para a história dos videogames.', '2025-11-01', '2025-11-18'],
            ],
            'mariana@gameshelf.com' => [
                ["Baldur's Gate 3", 'Steam (PC)', StatusJogo::CONCLUIDO, 10.0, 165, 'Melhor RPG da década. Astarion, Shadowheart e Karlach têm arcos inesquecíveis.', '2024-01-12', '2024-04-28'],
                ['The Witcher 3: Wild Hunt', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 140, 'Blood and Wine parece um jogo inteiro de tão bom. Missões secundárias impecáveis.', '2023-06-01', '2023-08-30'],
                ['Persona 5 Royal', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.5, 118, 'Estilo visual e trilha acid jazz únicos. O terceiro semestre de Royal vale cada hora.', '2024-09-10', '2024-12-20'],
                ['Final Fantasy VII Remake Intergrade', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.8, 46, 'Sistema de combate híbrido muito ágil e trilha sonora reorquestrada emocionante.', '2025-02-02', '2025-03-04'],
                ["Marvel's Spider-Man Remastered", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.1, 34, 'Balançar de teia por Manhattan nunca fica cansativo.', '2025-06-15', '2025-07-01'],
                ['Hollow Knight', 'Steam (PC)', StatusJogo::JOGANDO, 9.3, 29, 'A Cidade das Lágrimas tem uma das melhores atmosferas que já joguei.', '2026-01-09', null],
            ],
            'pedro@gameshelf.com' => [
                ['Sekiro: Shadows Die Twice', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.9, 58, 'Quando o ritmo de deflexão clica contra Genichiro e Isshin, vira o melhor combate da FromSoftware.', '2024-04-01', '2024-05-14'],
                ["Demon's Souls", 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 36, 'Gráficos absurdos no PS5 mantendo a alma do original de 2009.', '2024-12-01', '2024-12-28'],
                ['Dark Souls III', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.4, 88, 'Slave Knight Gael e Irmã Friede são batalhas épicas.', '2023-08-14', '2023-09-29'],
                ['Elden Ring', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 160, 'Build de fé/força atravessando todo o mapa sem pressa. Experiência definitiva.', '2024-06-10', '2024-08-19'],
                ['Black Myth: Wukong', 'Steam (PC)', StatusJogo::JOGANDO, 8.8, 31, 'Chefes muito criativos e visuais impressionantes.', '2026-02-01', null],
                ['Cyberpunk 2077', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.1, 74, 'Com a atualização 2.0 e Phantom Liberty o jogo atingiu todo seu potencial.', '2025-01-20', '2025-03-08'],
            ],
        ];

        foreach ($registrosPorUsuario as $email => $itens) {
            $usuario = $usuarios[$email] ?? null;
            if (! $usuario) {
                continue;
            }

            foreach ($itens as $entry) {
                [$nomeJogo, $nomePlat, $statusEnum, $nota, $horas, $comentario, $inicio, $fim] = $entry;
                $jogo = $jogosMap[$nomeJogo] ?? null;
                $plat = $plataformas[$nomePlat] ?? null;
                if (! $jogo || ! $plat) {
                    continue;
                }

                JogoBiblioteca::updateOrCreate(
                    [
                        'usuario_id' => $usuario->id,
                        'jogo_id' => $jogo->id,
                    ],
                    [
                        'plataforma_id' => $plat->id,
                        'status' => $statusEnum->value,
                        'nota' => $nota,
                        'horas_jogadas' => $horas,
                        'comentario' => $comentario,
                        'data_inicio' => $inicio,
                        'data_conclusao' => $fim,
                    ]
                );
            }
        }

        $perfisPadrao = [
            'teste@gameshelf.com' => [
                'jogo' => 'Elden Ring',
                'bio' => 'Apaixonado por RPGs de mundo aberto, soulslikes e boas narrativas no PC e PS5.',
            ],
            'ramon@gameshelf.com' => [
                'jogo' => 'Resident Evil 4',
                'bio' => 'Colecionador de jogos clássicos e remakes de ação no PS5 e Steam.',
            ],
            'lucas@gameshelf.com' => [
                'jogo' => 'Portal 2',
                'bio' => 'Fã de ficção científica, quebra-cabeças engenhosos e jogos da Remedy.',
            ],
            'mariana@gameshelf.com' => [
                'jogo' => "Baldur's Gate 3",
                'bio' => 'Explorando RPGs táticos, trilhas sonoras marcantes e histórias ramificadas.',
            ],
            'pedro@gameshelf.com' => [
                'jogo' => 'Sekiro: Shadows Die Twice',
                'bio' => 'Viciado em combates desafiadores, chefes memoráveis e 100% nas conquistas.',
            ],
        ];

        foreach ($perfisPadrao as $email => $perfilInfo) {
            $usuario = $usuarios[$email] ?? null;
            $jogoFavorito = $jogosMap[$perfilInfo['jogo']] ?? null;
            if (! $usuario) {
                continue;
            }

            $atualizar = [];
            if (empty($usuario->biografia)) {
                $atualizar['biografia'] = $perfilInfo['bio'];
            }
            if (! $usuario->jogo_favorito_id && $jogoFavorito) {
                $atualizar['jogo_favorito_id'] = $jogoFavorito->id;
            }
            if (! empty($atualizar)) {
                $usuario->update($atualizar);
            }
        }

        $admin = Usuario::updateOrCreate(
            ['email' => 'admin@gameshelf.com'],
            [
                'nome' => 'Administrador GameShelf',
                'senha' => Hash::make('admin12345'),
                'data_cadastro' => '2026-01-01',
                'is_admin' => true,
            ]
        );

        $reviewExemplo1 = JogoBiblioteca::where('usuario_id', $usuarios['pedro@gameshelf.com']->id)->first();
        $reviewExemplo2 = JogoBiblioteca::where('usuario_id', $usuarios['lucas@gameshelf.com']->id)->first();

        if ($reviewExemplo1) {
            Report::firstOrCreate(
                [
                    'usuario_id' => $usuarios['teste@gameshelf.com']->id,
                    'jogo_biblioteca_id' => $reviewExemplo1->id,
                    'motivo' => 'Spoiler sem aviso',
                ],
                [
                    'tipo' => 'review',
                    'descricao' => 'A review cita nomes dos chefes finais sem aviso de spoiler para quem ainda está jogando.',
                    'pagina_url' => '/catalogo/' . $reviewExemplo1->jogo_id,
                    'status' => 'pendente',
                ]
            );
        }

        if ($reviewExemplo2) {
            Report::firstOrCreate(
                [
                    'usuario_id' => $usuarios['mariana@gameshelf.com']->id,
                    'jogo_biblioteca_id' => $reviewExemplo2->id,
                    'motivo' => 'Conteúdo polêmico / ofensivo',
                ],
                [
                    'tipo' => 'review',
                    'descricao' => 'Comentário com tom agressivo contra jogadores casuais, solicitando revisão da moderação.',
                    'pagina_url' => '/catalogo/' . $reviewExemplo2->jogo_id,
                    'status' => 'em_analise',
                    'admin_id' => $admin->id,
                ]
            );
        }

        Report::firstOrCreate(
            [
                'usuario_id' => $usuarios['ramon@gameshelf.com']->id,
                'motivo' => 'Erro ao filtrar jogos por loja no mobile',
            ],
            [
                'tipo' => 'bug',
                'descricao' => 'Ao selecionar PlayStation 5 em tela pequena, o botão Filtrar fica colado na borda direita.',
                'pagina_url' => '/catalogo',
                'status' => 'pendente',
            ]
        );

        Report::firstOrCreate(
            [
                'usuario_id' => $usuarios['teste@gameshelf.com']->id,
                'motivo' => 'Capa quebrada em título de PS5',
            ],
            [
                'tipo' => 'bug',
                'descricao' => 'A capa de Gran Turismo 7 não estava carregando anteriormente.',
                'pagina_url' => '/catalogo',
                'status' => 'resolvido',
                'resposta_admin' => 'Corrigido! Atualizamos as URLs oficiais das capas de PS5 e adicionamos fallback automático.',
                'admin_id' => $admin->id,
                'resolvido_em' => now(),
            ]
        );

        $this->call(ComunidadeSeeder::class);
    }
}
