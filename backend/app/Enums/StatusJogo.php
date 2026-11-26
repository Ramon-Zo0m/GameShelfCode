<?php

namespace App\Enums;

use InvalidArgumentException;

enum StatusJogo: int
{
    case QUERO_JOGAR = 1;
    case JOGANDO = 2;
    case CONCLUIDO = 3;
    case ABANDONADO = 4;

    public function rotulo(): string
    {
        return match ($this) {
            self::QUERO_JOGAR => 'Quero Jogar',
            self::JOGANDO => 'Jogando',
            self::CONCLUIDO => 'Concluído',
            self::ABANDONADO => 'Abandonado',
        };
    }

    public function classeCss(): string
    {
        return match ($this) {
            self::QUERO_JOGAR => 'badge_status_quero_jogar',
            self::JOGANDO => 'badge_status_jogando',
            self::CONCLUIDO => 'badge_status_concluido',
            self::ABANDONADO => 'badge_status_abandonado',
        };
    }

    public static function opcoes(): array
    {
        $lista = [];
        foreach (self::cases() as $caso) {
            $lista[$caso->value] = $caso->rotulo();
        }

        return $lista;
    }

    public static function fromEntrada(int|string $valor): self
    {
        if (is_numeric($valor)) {
            $enum = self::tryFrom((int) $valor);
            if ($enum !== null) {
                return $enum;
            }
        }

        $normalizado = mb_strtolower(trim((string) $valor));

        return match ($normalizado) {
            'quero jogar', 'quero_jogar' => self::QUERO_JOGAR,
            'jogando' => self::JOGANDO,
            'concluido', 'concluído' => self::CONCLUIDO,
            'abandonado' => self::ABANDONADO,
            default => throw new InvalidArgumentException("Status de jogo inválido: {$valor}"),
        };
    }
}
