<?php

namespace App\Enums;

enum UserRole: string
{
    case Player = 'player';
    case SupportAgent = 'support_agent';

    public function label(): string
    {
        return match ($this) {
            self::Player => 'Jugador',
            self::SupportAgent => 'Agente de soporte',
        };
    }
}
