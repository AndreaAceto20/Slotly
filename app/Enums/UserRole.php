<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Client = 'client';
    case Professional = 'professional';

    public function label(): string
    {
        return match ($this) {
            self::Admin        => 'Admin',
            self::Professional => 'Professional',
            self::Client       => 'Client',
        };
    }
}
