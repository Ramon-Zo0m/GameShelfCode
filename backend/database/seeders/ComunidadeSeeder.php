<?php

namespace Database\Seeders;

use App\Enums\StatusJogo;
use App\Models\Jogo;
use App\Models\JogoBiblioteca;
use App\Models\Plataforma;
use App\Models\ReviewReacao;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ComunidadeSeeder extends Seeder
{
    public function run(): void
    {
        $jogos = Jogo::all()->keyBy('nome');
        $plataformas = Plataforma::all()->keyBy('nome');

        if ($jogos->isEmpty() || $plataformas->isEmpty()) {
            return;
        }

        $senhaHash = Hash::make('12345678');

        $perfisDemo = [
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

        foreach ($perfisDemo as $email => $info) {
            $u = Usuario::where('email', $email)->first();
            $j = $jogos->get($info['jogo']);
            if (! $u) {
                continue;
            }

            $atualizar = [];
            if (empty($u->biografia)) {
                $atualizar['biografia'] = $info['bio'];
            }
            if (! $u->jogo_favorito_id && $j) {
                $atualizar['jogo_favorito_id'] = $j->id;
            }
            if (! empty($atualizar)) {
                $u->update($atualizar);
            }
        }

        $reviewsPorJogo = [
            'God of War Ragnarök' => [
                'Combate pesado e visceral no DualSense. A relação entre Kratos e Atreus emociona do começo ao fim.',
                'Chefes opcionais das Valquírias/Berserkers exigem reflexo puro. O conteúdo de Valhalla eleva ainda mais o pacote.',
                'Ritmo um pouco lento no meio da campanha, mas o ato final e a trilha sonora compensam demais.',
            ],
            "Marvel's Spider-Man Remastered" => [
                'Passear por Nova York lançando teias continua sendo a locomoção mais divertida dos videogames.',
                'História do Peter muito bem construída e visual impecável no modo desempenho.',
                'As missões secundárias repetem um pouco a fórmula, porém o combate acrobático nunca cansa.',
            ],
            "Marvel's Spider-Man: Miles Morales" => [
                'Mais curto que o primeiro, mas com ritmo enxuto e poderes bioelétricos sensacionais.',
                'Clima natalino no Harlem deixou a ambientação incrível. Ótima experiência para zerar em um fim de semana.',
            ],
            'Horizon Forbidden West' => [
                'Combate tático contra máquinas gigantes é único. Cada peça arrancada com o arco muda a luta.',
                'Mundo aberto belíssimo, apesar de excesso de diálogos em algumas missões secundárias.',
            ],
            'The Last of Us Part I' => [
                'Obra-prima narrativa. Mesmo jogando anos depois, a jornada de Joel e Ellie continua impactante.',
                'Visual reconstruído no PS5 deixou cada expressão facial ainda mais carregada de emoção.',
            ],
            "Ghost of Tsushima DIRECTOR'S CUT" => [
                'Direção de arte espetacular: campos de flores ao vento e duelos de katana cinematográficos.',
                'A Ilha Iki aprofunda muito bem o passado do Jin. Um dos mundos abertos mais agradáveis de explorar.',
            ],
            'Returnal' => [
                'Bullet hell em terceira pessoa com áudio 3D assustadoramente bom. Difícil largar até derrotar o próximo chefe.',
                'Exige paciência no início, mas quando o gameplay clica vira uma descarga constante de adrenalina.',
            ],
            'Ratchet & Clank: Rift Apart' => [
                'Parece uma animação jogável. A troca instantânea entre dimensões e as armas criativas são fantásticas.',
                'Platina deliciosa, leve e super polida do início ao fim.',
            ],
            'Helldivers 2' => [
                'Caos cooperativo perfeito com amigos. Cada extração no último segundo gera histórias memoráveis.',
                'Divertido demais em esquadrão fechado; jogando sozinho perde metade da graça.',
            ],
            'Final Fantasy VII Remake Intergrade' => [
                'Midgar ganhou vida de um jeito emocionante. Sistema de combate mistura ação e estratégia na medida certa.',
                'A trilha sonora reorquestrada arrepia em cada chefe, mesmo com alguns capítulos esticados.',
            ],
            'Stellar Blade' => [
                'Parry muito responsivo e combates de chefe excelentes. A trilha sonora vocal surpreendeu bastante.',
                'Excelente jogo de ação linear, lembrando a era de ouro dos hack and slash com toques modernos.',
            ],
            'Gran Turismo 7' => [
                'Sensação de dirigir carros clássicos no volante ou no DualSense é viciante.',
                'Faltou uma campanha mais tradicional sem depender tanto do Café, mas na pista é imbatível.',
            ],
            "Demon's Souls" => [
                'Visual de nova geração absurdo mantendo exatamente o level design implacável do clássico.',
                'Relembra por que Boletaria começou toda a febre soulslike. Curto, direto e tenso.',
            ],
            'Astro Bot' => [
                'Criatividade pura em cada fase. Celebra a história dos jogos com gameplay de plataforma impecável.',
                'Sorriso no rosto da primeira à última fase. Uso genial dos gatilhos adaptáveis.',
            ],
            'Elden Ring' => [
                'Senso de descoberta incomparável. Sempre existe uma masmorra ou chefe escondido atrás da próxima colina.',
                'Centenas de builds possíveis e chefes icônicos. Um marco absoluto nos RPGs de ação.',
                'Shadow of the Erdtree e o jogo base entregam mais conteúdo de qualidade do que quase qualquer outro título.',
            ],
            "Baldur's Gate 3" => [
                'Liberdade absurda de interpretação. Cada decisão tem consequência real dezenas de horas depois.',
                'Companheiros memoráveis e combate por turnos super criativo usando o cenário.',
                'O Ato 3 pesa um pouco na performance em áreas cheias, mas ainda é o melhor RPG da década.',
            ],
            'Cyberpunk 2077' => [
                'Depois das atualizações e de Phantom Liberty, Night City finalmente entrega tudo o que prometeu.',
                'História envolvente com builds de netrunner e katana extremamente divertidas.',
                'Direção de arte futurista sem igual e personagens secundários muito bem escritos.',
            ],
            'Red Dead Redemption 2' => [
                'Nível de detalhe impressionante. Arthur Morgan tem um dos melhores arcos da história dos games.',
                'Ritmo contemplativo que nem sempre agrada quem quer ação imediata, mas recompensa quem mergulha no mundo.',
            ],
            'The Witcher 3: Wild Hunt' => [
                'Missões secundárias escritas com cuidado de história principal. Blood and Wine fecha tudo com chave de ouro.',
                'O combate envelheceu um pouco, porém o universo, os contratos e Gwent continuam viciantes.',
            ],
            'Hollow Knight' => [
                'Hallownest tem atmosfera melancólica inesquecível. Trilha no piano e exploração não-linear perfeitas.',
                'Desafio justo e progressão recompensadora. O Panteão coloca suas habilidades à prova.',
            ],
            'Hades' => [
                'Loop roguelike viciante: até morrer dá vontade porque avança diálogos excelentes com os deuses.',
                'Combate ágil com armas variadas e trilha sonora que sobe a adrenalina em cada fuga.',
            ],
            'Stardew Valley' => [
                'Perfeito para desacelerar depois do trabalho. Sempre tem mais um dia na fazenda antes de dormir.',
                'Quantidade impressionante de conteúdo criado com carinho. Melhor jogo aconchegante da minha biblioteca.',
            ],
            'Counter-Strike 2' => [
                'Clássico competitivo atemporal. Cada round econômico bem jogado traz uma tensão única.',
                'Ótimo com time fechado na Steam; em partidas aleatórias a experiência varia bastante.',
            ],
            'Portal 2' => [
                'Roteiro hilário e quebra-cabeças geniais que fazem você se sentir um gênio ao resolver.',
                'Co-op obrigatório para jogar em dupla e rir muito com os portais.',
            ],
            'Resident Evil 4' => [
                'Equilíbrio raro entre ação frenética e terror de sobrevivência. O parry com a faca mudou tudo.',
                'Respeita cada cena icônica do clássico de PS2 enquanto moderniza controle e ritmo.',
            ],
            'Dark Souls III' => [
                'Melhor sequência de chefes da trilogia: Irmã Friede, Nameless King e Gael são inesquecíveis.',
                'Mais linear que o primeiro, mas o ritmo ágil das batalhas compensa em cada área.',
            ],
            'Sekiro: Shadows Die Twice' => [
                'Quando você entende o som das espadas e o ritmo do parry, não existe combate mais satisfatório.',
                'Sem depender de farm de nível: quem evolui de verdade é o jogador tentativa após tentativa.',
            ],
            'Terraria' => [
                'Parece simples no início e de repente você está enfrentando chefes cósmicos com asas e armas laser.',
                'Custo-benefício absurdo para explorar e construir em grupo.',
            ],
            'Persona 5 Royal' => [
                'Estilo visual e trilha acid jazz inconfundíveis. Dá saudade dos amigos virtuais quando termina.',
                'Cento e vinte horas que passam voando entre escola, confidentes e Palácios.',
            ],
            'Black Myth: Wukong' => [
                'Chefes cheios de personalidade inspirados na mitologia chinesa e animações impressionantes.',
                'Algumas paredes invisíveis incomodam na exploração, mas as lutas principais brilham muito.',
            ],
            'Alan Wake 2' => [
                'Experiência multimídia ousada com narrativa dupla brilhante e o inesquecível capítulo musical.',
                'Clima sombrio constante e mistério que prende do começo ao fim.',
            ],
            'Fortnite' => [
                'Modo Sem Construção deu fôlego novo para jogar em squad com a galera toda sexta à noite.',
                'Eventos ao vivo e variedade absurda de modos mantêm o jogo sempre movimentado.',
            ],
            'Rocket League' => [
                'Fácil de entender em dois minutos e impossível de dominar completamente mesmo após centenas de horas.',
                'Partidas de 5 minutos perfeitas para sessões rápidas.',
            ],
            'Grand Theft Auto V' => [
                'Campanha cinematográfica com três protagonistas carismáticos e mundo vivo cheio de detalhes.',
                'Clássico que atravessa gerações mantendo ritmo excelente nas missões principais.',
            ],
            'Control Ultimate Edition' => [
                'Arremessar concreto com telecinese destrói o cenário de um jeito delicioso.',
                'A Casa Mais Antiga tem o melhor lore paranormal que já explorei em um jogo de ação.',
            ],
            'Kingdom Hearts HD 1.5+2.5 ReMIX' => [
                'Nostalgia pura de PS2. Kingdom Hearts II Final Mix ainda tem um dos melhores combates de RPG de ação.',
                'História maluca na medida certa e trilha da Yoko Shimomura emocionante.',
            ],
            'Fall Guys' => [
                'Gincana colorida hilária para rir com amigos sem estresse.',
                'Bom para partidas curtas e casuais.',
            ],
            "Assassin's Creed Mirage" => [
                'Volta bem-vinda às raízes de furtividade em uma Bagdá compacta e muito bem detalhada.',
                'Bom ritmo para quem estava cansado de mapas gigantescos de 100 horas.',
            ],
            'Dead by Daylight' => [
                'Tensão multiplayer única tanto jogando de sobrevivente quanto caçando como assassino.',
                'Curva de aprendizado puxada pelos perks, mas rende ótimas partidas em grupo.',
            ],
            'Rise of the Tomb Raider' => [
                'Exploração de tumbas congeladas com bom equilíbrio entre ação, stealth e enigmas.',
                'Visual envelheceu muito bem e a campanha tem ótimo ritmo cinematográfico.',
            ],
            'Borderlands 3' => [
                'Gunplay muito mais responsivo que nos anteriores e variedade absurda de armas malucas.',
                'História fraca nos vilões, mas o gameplay cooperativo e o loot carregam fácil.',
            ],
            'Sifu' => [
                'Cada corredor parece cena de filme de artes marciais. Dominar o museu envelhecendo pouco dá muito orgulho.',
                'Curto, exigente e extremamente recompensador ao repetir fases para melhorar a idade final.',
            ],
        ];

        $contas = [
            [
                'nome' => 'Camila Indie',
                'email' => 'camila.indie@gameshelf.com',
                'data' => '2025-11-04',
                'bio' => 'Fã de jogos independentes, metroidvanias e trilhas sonoras marcantes no PC.',
                'fav' => 'Hollow Knight',
                'jogos' => [
                    ['Hollow Knight', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 62],
                    ['Hades', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.6, 54],
                    ['Stardew Valley', 'Nintendo Switch', StatusJogo::JOGANDO, 9.2, 118],
                    ['Terraria', 'Steam (PC)', StatusJogo::CONCLUIDO, 8.9, 95],
                    ['Portal 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 14],
                    ['Astro Bot', 'PlayStation 5', StatusJogo::QUERO_JOGAR, null, 0],
                ],
            ],
            [
                'nome' => 'Thiago FPS',
                'email' => 'thiago.fps@gameshelf.com',
                'data' => '2025-11-12',
                'bio' => 'Competitivo no PC, tiro tático à noite e campanhas cooperativas nos fins de semana.',
                'fav' => 'Counter-Strike 2',
                'jogos' => [
                    ['Counter-Strike 2', 'Steam (PC)', StatusJogo::JOGANDO, 8.6, 480],
                    ['Helldivers 2', 'Steam (PC)', StatusJogo::JOGANDO, 9.1, 78],
                    ['Borderlands 3', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.1, 41],
                    ['Resident Evil 4', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.4, 24],
                    ['Fortnite', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 7.8, 130],
                ],
            ],
            [
                'nome' => 'Beatriz Plataformas',
                'email' => 'beatriz.plat@gameshelf.com',
                'data' => '2025-11-20',
                'bio' => 'Apaixonada por jogos de plataforma 3D, aventuras coloridas e coop de sofá.',
                'fav' => 'Astro Bot',
                'jogos' => [
                    ['Astro Bot', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.9, 22],
                    ['Ratchet & Clank: Rift Apart', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.2, 19],
                    ['Fall Guys', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 7.9, 36],
                    ['Kingdom Hearts HD 1.5+2.5 ReMIX', 'PlayStation 5', StatusJogo::JOGANDO, 9.0, 44],
                    ['Hollow Knight', 'Nintendo Switch', StatusJogo::CONCLUIDO, 9.3, 47],
                ],
            ],
            [
                'nome' => 'Rafael Platinum',
                'email' => 'rafael.platina@gameshelf.com',
                'data' => '2025-11-28',
                'bio' => 'Caçador de troféus de platina no PS5. Só passo para o próximo jogo após fechar 100%.',
                'fav' => 'God of War Ragnarök',
                'jogos' => [
                    ['God of War Ragnarök', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.8, 68],
                    ["Marvel's Spider-Man Remastered", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.3, 45],
                    ["Marvel's Spider-Man: Miles Morales", 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 21],
                    ["Ghost of Tsushima DIRECTOR'S CUT", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.6, 72],
                    ['Stellar Blade', 'PlayStation 5', StatusJogo::JOGANDO, 9.0, 29],
                    ['Horizon Forbidden West', 'PlayStation 5', StatusJogo::QUERO_JOGAR, null, 0],
                ],
            ],
            [
                'nome' => 'Juliana Terror',
                'email' => 'juliana.terror@gameshelf.com',
                'data' => '2025-12-03',
                'bio' => 'Luz apagada, fone no máximo e muito survival horror psicológico.',
                'fav' => 'Alan Wake 2',
                'jogos' => [
                    ['Alan Wake 2', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.7, 28],
                    ['Resident Evil 4', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 34],
                    ['The Last of Us Part I', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.8, 22],
                    ['Control Ultimate Edition', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.9, 24],
                    ['Dead by Daylight', 'Steam (PC)', StatusJogo::JOGANDO, 8.0, 96],
                ],
            ],
            [
                'nome' => 'Gabriel Metroidvania',
                'email' => 'gabriel.mv@gameshelf.com',
                'data' => '2025-12-09',
                'bio' => 'Explorando mapas interconectados, segredos escondidos e chefes rápidos.',
                'fav' => 'Control Ultimate Edition',
                'jogos' => [
                    ['Control Ultimate Edition', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.2, 26],
                    ['Hollow Knight', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 58],
                    ['Sifu', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.1, 20],
                    ['Returnal', 'PlayStation 5', StatusJogo::JOGANDO, 9.0, 31],
                    ['Sekiro: Shadows Die Twice', 'Steam (PC)', StatusJogo::QUERO_JOGAR, null, 0],
                ],
            ],
            [
                'nome' => 'Fernanda Lore',
                'email' => 'fernanda.lore@gameshelf.com',
                'data' => '2025-12-15',
                'bio' => 'Leio cada diário e codex dentro dos jogos. Para mim, roteiro bom vem antes de tudo.',
                'fav' => 'The Witcher 3: Wild Hunt',
                'jogos' => [
                    ['The Witcher 3: Wild Hunt', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.9, 155],
                    ["Baldur's Gate 3", 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 142],
                    ['Red Dead Redemption 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 110],
                    ['Alan Wake 2', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.3, 25],
                    ['Cyberpunk 2077', 'Steam (PC)', StatusJogo::JOGANDO, 9.1, 48],
                ],
            ],
            [
                'nome' => 'Mateus Speedrun',
                'email' => 'mateus.speed@gameshelf.com',
                'data' => '2025-12-22',
                'bio' => 'Jogos curtos, precisos e com combate técnico para melhorar o tempo a cada run.',
                'fav' => 'Sifu',
                'jogos' => [
                    ['Sifu', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.5, 42],
                    ['Hades', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.4, 84],
                    ['Portal 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.6, 29],
                    ['Sekiro: Shadows Die Twice', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 65],
                    ['Returnal', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.8, 37],
                ],
            ],
            [
                'nome' => 'Larissa Cozy',
                'email' => 'larissa.cozy@gameshelf.com',
                'data' => '2026-01-04',
                'bio' => 'Fazendinhas, construção relaxante, RPGs leves e aventuras para curtir sem pressa.',
                'fav' => 'Stardew Valley',
                'jogos' => [
                    ['Stardew Valley', 'Steam (PC)', StatusJogo::JOGANDO, 9.9, 260],
                    ['Terraria', 'Steam (PC)', StatusJogo::JOGANDO, 8.8, 92],
                    ['Astro Bot', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 19],
                    ['Fall Guys', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 8.1, 28],
                    ['Portal 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.4, 15],
                ],
            ],
            [
                'nome' => 'Bruno SimRacing',
                'email' => 'bruno.racing@gameshelf.com',
                'data' => '2026-01-08',
                'bio' => 'Volante no cockpit, voltas limpas em Nürburgring e partidas rápidas de Rocket League.',
                'fav' => 'Gran Turismo 7',
                'jogos' => [
                    ['Gran Turismo 7', 'PlayStation 5', StatusJogo::JOGANDO, 9.4, 195],
                    ['Rocket League', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 9.0, 310],
                    ['Grand Theft Auto V', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 58],
                    ['Cyberpunk 2077', 'Steam (PC)', StatusJogo::ABANDONADO, 7.2, 16],
                    ['Astro Bot', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.1, 14],
                ],
            ],
            [
                'nome' => 'Amanda Tática',
                'email' => 'amanda.tatica@gameshelf.com',
                'data' => '2026-01-12',
                'bio' => 'Combate por turnos, planejamento de build e escolhas morais difíceis.',
                'fav' => 'Persona 5 Royal',
                'jogos' => [
                    ['Persona 5 Royal', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 134],
                    ["Baldur's Gate 3", 'Steam (PC)', StatusJogo::CONCLUIDO, 9.9, 178],
                    ['Final Fantasy VII Remake Intergrade', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 44],
                    ['The Witcher 3: Wild Hunt', 'Steam (PC)', StatusJogo::JOGANDO, 9.4, 62],
                    ['Kingdom Hearts HD 1.5+2.5 ReMIX', 'Epic Games Store (PC)', StatusJogo::QUERO_JOGAR, null, 0],
                ],
            ],
            [
                'nome' => 'Diego Souls',
                'email' => 'diego.souls@gameshelf.com',
                'data' => '2026-01-16',
                'bio' => 'Se tem barra de stamina e chefe com duas fases, já está na minha lista.',
                'fav' => 'Dark Souls III',
                'jogos' => [
                    ['Dark Souls III', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 112],
                    ['Elden Ring', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.9, 190],
                    ["Demon's Souls", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.0, 41],
                    ['Sekiro: Shadows Die Twice', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 74],
                    ['Black Myth: Wukong', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.1, 49],
                    ['Stellar Blade', 'PlayStation 5', StatusJogo::JOGANDO, 8.7, 23],
                ],
            ],
            [
                'nome' => 'Isabela Narrativa',
                'email' => 'isabela.historia@gameshelf.com',
                'data' => '2026-01-19',
                'bio' => 'Jogos cinematográficos, trilhas emocionantes e aventuras para marcar na memória.',
                'fav' => 'The Last of Us Part I',
                'jogos' => [
                    ['The Last of Us Part I', 'PlayStation 5', StatusJogo::CONCLUIDO, 10.0, 21],
                    ['Red Dead Redemption 2', 'PlayStation 4', StatusJogo::CONCLUIDO, 9.8, 96],
                    ['God of War Ragnarök', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 46],
                    ['Rise of the Tomb Raider', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.5, 22],
                    ["Ghost of Tsushima DIRECTOR'S CUT", 'PlayStation 5', StatusJogo::JOGANDO, 9.2, 33],
                ],
            ],
            [
                'nome' => 'Vinícius Coop',
                'email' => 'vinicius.coop@gameshelf.com',
                'data' => '2026-01-24',
                'bio' => 'Organizo a call da galera todo fim de semana. Multiplayer bom é multiplayer rindo.',
                'fav' => 'Helldivers 2',
                'jogos' => [
                    ['Helldivers 2', 'PlayStation 5', StatusJogo::JOGANDO, 9.5, 118],
                    ['Fortnite', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 8.4, 205],
                    ['Rocket League', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 8.9, 144],
                    ['Borderlands 3', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.3, 52],
                    ['Dead by Daylight', 'Steam (PC)', StatusJogo::ABANDONADO, 6.8, 19],
                ],
            ],
            [
                'nome' => 'Carolina Arcade',
                'email' => 'carolina.arcade@gameshelf.com',
                'data' => '2026-01-29',
                'bio' => 'Ritmo rápido, combate estiloso e zero enrolação nos menus.',
                'fav' => 'Hades',
                'jogos' => [
                    ['Hades', 'Nintendo Switch', StatusJogo::CONCLUIDO, 9.8, 91],
                    ['Sifu', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.0, 27],
                    ['Returnal', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.2, 43],
                    ['Rocket League', 'Steam (PC)', StatusJogo::JOGANDO, 8.7, 76],
                    ['Stellar Blade', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 32],
                ],
            ],
            [
                'nome' => 'Henrique Clássicos',
                'email' => 'henrique.16bit@gameshelf.com',
                'data' => '2026-02-02',
                'bio' => 'Cresci no SNES e PS2, hoje revisito remakes fiéis e jogos com alma clássica.',
                'fav' => 'Kingdom Hearts HD 1.5+2.5 ReMIX',
                'jogos' => [
                    ['Kingdom Hearts HD 1.5+2.5 ReMIX', 'PlayStation 4', StatusJogo::CONCLUIDO, 9.5, 68],
                    ['Final Fantasy VII Remake Intergrade', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.1, 47],
                    ['Resident Evil 4', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.6, 30],
                    ["Demon's Souls", 'PlayStation 5', StatusJogo::CONCLUIDO, 8.8, 33],
                    ['Astro Bot', 'PlayStation 5', StatusJogo::JOGANDO, 9.4, 11],
                ],
            ],
            [
                'nome' => 'Natália Stealth',
                'email' => 'natalia.stealth@gameshelf.com',
                'data' => '2026-02-06',
                'bio' => 'Prefiro passar por todo o mapa sem ser vista do que sair atirando.',
                'fav' => "Assassin's Creed Mirage",
                'jogos' => [
                    ["Assassin's Creed Mirage", 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.6, 26],
                    ["Ghost of Tsushima DIRECTOR'S CUT", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 51],
                    ['Rise of the Tomb Raider', 'Steam (PC)', StatusJogo::CONCLUIDO, 8.4, 24],
                    ['Sekiro: Shadows Die Twice', 'Steam (PC)', StatusJogo::JOGANDO, 9.2, 34],
                    ['The Last of Us Part I', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.4, 19],
                ],
            ],
            [
                'nome' => 'Felipe MundoAberto',
                'email' => 'felipe.openworld@gameshelf.com',
                'data' => '2026-02-10',
                'bio' => 'Se posso explorar o mapa inteiro por 120 horas antes da missão final, melhor ainda.',
                'fav' => 'Red Dead Redemption 2',
                'jogos' => [
                    ['Red Dead Redemption 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.9, 165],
                    ['Horizon Forbidden West', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 78],
                    ['Grand Theft Auto V', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.1, 82],
                    ['The Witcher 3: Wild Hunt', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.6, 125],
                    ["Marvel's Spider-Man Remastered", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.0, 36],
                ],
            ],
            [
                'nome' => 'Sofia JRPG',
                'email' => 'sofia.jrpg@gameshelf.com',
                'data' => '2026-02-13',
                'bio' => 'Turnos, trilhas orquestradas e campanhas de 100 horas no PC e PlayStation.',
                'fav' => 'Final Fantasy VII Remake Intergrade',
                'jogos' => [
                    ['Final Fantasy VII Remake Intergrade', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.6, 54],
                    ['Persona 5 Royal', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 128],
                    ['Kingdom Hearts HD 1.5+2.5 ReMIX', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 9.0, 39],
                    ['Stellar Blade', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.8, 34],
                    ["Baldur's Gate 3", 'Steam (PC)', StatusJogo::QUERO_JOGAR, null, 0],
                ],
            ],
            [
                'nome' => 'Gustavo Cyberpunk',
                'email' => 'gustavo.cyber@gameshelf.com',
                'data' => '2026-02-17',
                'bio' => 'Ficção científica, distopias neon e RPGs em primeira pessoa.',
                'fav' => 'Cyberpunk 2077',
                'jogos' => [
                    ['Cyberpunk 2077', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.6, 115],
                    ['Portal 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.5, 18],
                    ['Control Ultimate Edition', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.0, 25],
                    ['Returnal', 'PlayStation 5', StatusJogo::JOGANDO, 8.9, 27],
                    ['Horizon Forbidden West', 'PlayStation 5', StatusJogo::ABANDONADO, 7.1, 14],
                ],
            ],
            [
                'nome' => 'Letícia Survival',
                'email' => 'leticia.surv@gameshelf.com',
                'data' => '2026-02-20',
                'bio' => 'Gerenciamento de munição, puzzles clássicos e sustos na medida certa.',
                'fav' => 'Resident Evil 4',
                'jogos' => [
                    ['Resident Evil 4', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 36],
                    ['Alan Wake 2', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.4, 24],
                    ['Dead by Daylight', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 8.2, 64],
                    ['The Last of Us Part I', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 20],
                    ['Rise of the Tomb Raider', 'Steam (PC)', StatusJogo::CONCLUIDO, 8.3, 21],
                ],
            ],
            [
                'nome' => 'André Roguelike',
                'email' => 'andre.rogue@gameshelf.com',
                'data' => '2026-02-24',
                'bio' => 'Se o jogo tem builds aleatórias e fator replay infinito, já ganhei minha semana.',
                'fav' => 'Returnal',
                'jogos' => [
                    ['Returnal', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.6, 67],
                    ['Hades', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.7, 108],
                    ['Terraria', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.0, 140],
                    ['Sifu', 'Steam (PC)', StatusJogo::JOGANDO, 8.9, 18],
                    ['Dark Souls III', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.3, 71],
                ],
            ],
            [
                'nome' => 'Patrícia Aventura',
                'email' => 'patricia.adv@gameshelf.com',
                'data' => '2026-02-27',
                'bio' => 'Aventuras de ação, heróis carismáticos e mundos ricos em exploração.',
                'fav' => "Marvel's Spider-Man Remastered",
                'jogos' => [
                    ["Marvel's Spider-Man Remastered", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.4, 41],
                    ["Marvel's Spider-Man: Miles Morales", 'PlayStation 5', StatusJogo::CONCLUIDO, 8.8, 17],
                    ['Rise of the Tomb Raider', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.7, 25],
                    ['God of War Ragnarök', 'PlayStation 5', StatusJogo::JOGANDO, 9.3, 30],
                    ['Ratchet & Clank: Rift Apart', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.0, 16],
                ],
            ],
            [
                'nome' => 'Rodrigo BossRush',
                'email' => 'rodrigo.boss@gameshelf.com',
                'data' => '2026-03-02',
                'bio' => 'Avalio jogos principalmente pelo design de chefes e precisão dos controles.',
                'fav' => 'Black Myth: Wukong',
                'jogos' => [
                    ['Black Myth: Wukong', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.4, 53],
                    ['Sekiro: Shadows Die Twice', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 61],
                    ['Elden Ring', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.6, 138],
                    ['Stellar Blade', 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 35],
                    ['Hollow Knight', 'Steam (PC)', StatusJogo::JOGANDO, 9.4, 41],
                ],
            ],
            [
                'nome' => 'Vitória Sandbox',
                'email' => 'vitoria.sb@gameshelf.com',
                'data' => '2026-03-05',
                'bio' => 'Construção, sobrevivência em grupo e servidores com amigos de longa data.',
                'fav' => 'Terraria',
                'jogos' => [
                    ['Terraria', 'Steam (PC)', StatusJogo::JOGANDO, 9.5, 220],
                    ['Stardew Valley', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.3, 105],
                    ['Grand Theft Auto V', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.8, 70],
                    ['Fortnite', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 8.0, 88],
                    ['Fall Guys', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 7.7, 22],
                ],
            ],
            [
                'nome' => 'Caio Competitivo',
                'email' => 'caio.comp@gameshelf.com',
                'data' => '2026-03-08',
                'bio' => 'Foco em ranqueadas, mecânica apurada e leitura de partida.',
                'fav' => 'Rocket League',
                'jogos' => [
                    ['Rocket League', 'Epic Games Store (PC)', StatusJogo::JOGANDO, 9.6, 420],
                    ['Counter-Strike 2', 'Steam (PC)', StatusJogo::JOGANDO, 8.7, 310],
                    ['Gran Turismo 7', 'PlayStation 5', StatusJogo::JOGANDO, 8.8, 54],
                    ['Helldivers 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 8.9, 48],
                    ['Sifu', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.1, 23],
                ],
            ],
            [
                'nome' => 'Daniela Samurai',
                'email' => 'daniela.samurai@gameshelf.com',
                'data' => '2026-03-11',
                'bio' => 'Admiradora de cenários históricos, duelos de espada e fotografia in-game.',
                'fav' => "Ghost of Tsushima DIRECTOR'S CUT",
                'jogos' => [
                    ["Ghost of Tsushima DIRECTOR'S CUT", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.8, 66],
                    ['Sekiro: Shadows Die Twice', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.5, 55],
                    ["Assassin's Creed Mirage", 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 8.4, 24],
                    ['Black Myth: Wukong', 'Steam (PC)', StatusJogo::JOGANDO, 9.0, 29],
                    ['Elden Ring', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.4, 112],
                ],
            ],
            [
                'nome' => 'Leonardo SciFi',
                'email' => 'leonardo.scifi@gameshelf.com',
                'data' => '2026-03-14',
                'bio' => 'Espaço sideral, viagens temporais e inteligência artificial sarcástica.',
                'fav' => 'Horizon Forbidden West',
                'jogos' => [
                    ['Horizon Forbidden West', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.3, 64],
                    ['Portal 2', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.8, 17],
                    ['Cyberpunk 2077', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.2, 84],
                    ['Ratchet & Clank: Rift Apart', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.0, 18],
                    ['Helldivers 2', 'PlayStation 5', StatusJogo::JOGANDO, 8.8, 42],
                ],
            ],
            [
                'nome' => 'Bianca Looter',
                'email' => 'bianca.loot@gameshelf.com',
                'data' => '2026-03-17',
                'bio' => 'Adoro melhorar equipamentos, testar sinergias e jogar em co-op caótico.',
                'fav' => 'Borderlands 3',
                'jogos' => [
                    ['Borderlands 3', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.0, 74],
                    ['Dark Souls III', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.2, 68],
                    ['Elden Ring', 'Steam (PC)', StatusJogo::CONCLUIDO, 9.6, 128],
                    ["Baldur's Gate 3", 'Steam (PC)', StatusJogo::JOGANDO, 9.5, 59],
                    ['Returnal', 'PlayStation 5', StatusJogo::QUERO_JOGAR, null, 0],
                ],
            ],
            [
                'nome' => 'Eduardo NextGen',
                'email' => 'eduardo.next@gameshelf.com',
                'data' => '2026-03-21',
                'bio' => 'Sempre testando os títulos mais bonitos do PS5 e PC no máximo de fidelidade.',
                'fav' => 'Ratchet & Clank: Rift Apart',
                'jogos' => [
                    ['Ratchet & Clank: Rift Apart', 'PlayStation 5', StatusJogo::CONCLUIDO, 9.5, 20],
                    ["Demon's Souls", 'PlayStation 5', StatusJogo::CONCLUIDO, 9.1, 34],
                    ['Alan Wake 2', 'Epic Games Store (PC)', StatusJogo::CONCLUIDO, 9.4, 26],
                    ['Gran Turismo 7', 'PlayStation 5', StatusJogo::JOGANDO, 9.0, 48],
                    ["Marvel's Spider-Man: Miles Morales", 'PlayStation 5', StatusJogo::CONCLUIDO, 8.9, 18],
                ],
            ],
        ];

        $indiceReview = 0;
        $reviewsCriadasIds = [];
        $usuariosComunidade = [];

        foreach ($contas as $idx => $conta) {
            $jogoFavorito = $jogos->get($conta['fav']);

            $usuario = Usuario::firstOrCreate(
                ['email' => $conta['email']],
                [
                    'nome' => $conta['nome'],
                    'senha' => $senhaHash,
                    'data_cadastro' => $conta['data'],
                    'biografia' => $conta['bio'],
                    'jogo_favorito_id' => $jogoFavorito?->id,
                    'is_admin' => false,
                ]
            );

            $updUsuario = [];
            if (empty($usuario->biografia)) {
                $updUsuario['biografia'] = $conta['bio'];
            }
            if (! $usuario->jogo_favorito_id && $jogoFavorito) {
                $updUsuario['jogo_favorito_id'] = $jogoFavorito->id;
            }
            if (! empty($updUsuario)) {
                $usuario->update($updUsuario);
            }

            $usuariosComunidade[] = $usuario;

            foreach ($conta['jogos'] as $pos => $entrada) {
                [$nomeJogo, $nomePlataforma, $statusEnum, $nota, $horas] = $entrada;
                $jogo = $jogos->get($nomeJogo);
                $plataforma = $plataformas->get($nomePlataforma);

                if (! $jogo || ! $plataforma) {
                    continue;
                }

                $frases = $reviewsPorJogo[$nomeJogo] ?? ['Excelente título na minha coleção do GameShelf.'];
                $comentario = null;
                if ($statusEnum !== StatusJogo::QUERO_JOGAR) {
                    $comentario = $frases[($idx + $pos) % count($frases)];
                }

                $dataInicio = $statusEnum === StatusJogo::QUERO_JOGAR
                    ? null
                    : date('Y-m-d', strtotime($conta['data'] . ' +' . (($pos + 1) * 3) . ' days'));
                $dataConclusao = $statusEnum === StatusJogo::CONCLUIDO && $dataInicio
                    ? date('Y-m-d', strtotime($dataInicio . ' +' . max(4, (int) ceil($horas / 3)) . ' days'))
                    : null;

                $registro = JogoBiblioteca::firstOrCreate(
                    [
                        'usuario_id' => $usuario->id,
                        'jogo_id' => $jogo->id,
                    ],
                    [
                        'plataforma_id' => $plataforma->id,
                        'status' => $statusEnum->value,
                        'nota' => $nota,
                        'horas_jogadas' => $horas,
                        'comentario' => $comentario,
                        'data_inicio' => $dataInicio,
                        'data_conclusao' => $dataConclusao,
                    ]
                );

                if (! empty($registro->comentario)) {
                    $reviewsCriadasIds[] = ['id' => $registro->id, 'autor_id' => $usuario->id];
                }

                $indiceReview++;
            }
        }

        $todasReviewsComTexto = JogoBiblioteca::whereNotNull('comentario')
            ->where('comentario', '!=', '')
            ->get(['id', 'usuario_id']);

        $leitoresIds = collect($usuariosComunidade)
            ->pluck('id')
            ->merge(Usuario::where('is_admin', false)->pluck('id'))
            ->unique()
            ->values()
            ->all();

        $totalLeitores = count($leitoresIds);
        if ($totalLeitores > 1) {
            foreach ($todasReviewsComTexto as $rIdx => $rev) {
                $qtdReacoes = 2 + ($rIdx % 4);
                for ($step = 0; $step < $qtdReacoes; $step++) {
                    $reatorId = $leitoresIds[($rIdx * 3 + $step * 5) % $totalLeitores];
                    if ((int) $reatorId === (int) $rev->usuario_id) {
                        continue;
                    }

                    $tipo = (($rIdx + $step) % 6 === 0)
                        ? ReviewReacao::TIPO_DISLIKE
                        : ReviewReacao::TIPO_LIKE;

                    ReviewReacao::firstOrCreate(
                        [
                            'jogo_biblioteca_id' => $rev->id,
                            'usuario_id' => $reatorId,
                        ],
                        [
                            'tipo' => $tipo,
                        ]
                    );
                }
            }
        }
    }
}
