<?php

namespace App\Enums;

enum Role: string
{
    case USER = 'user';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::USER => 'User',
            self::ADMIN => 'Admin',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::USER => 'dashboard',
            self::ADMIN => 'admin.dashboard',
        };
    }

    public function layout()
    {
        return match ($this) {
            self::USER => 'user',
            self::ADMIN => 'admin',
        };
    }
}
