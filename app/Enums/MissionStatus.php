<?php

namespace App\Enums;

enum MissionStatus: string
{
    case Started = 'started';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Started => 'Started',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Started => 'blue-500',
            self::Completed => 'green-500',
            self::Cancelled => 'red-500',
        };
    }
}
