<?php

namespace App;

enum Space: string
{
    case Professional = 'professional';
    case Personal = 'personal';

    public function label(): string
    {
        return match ($this) {
            self::Professional => 'Professionnel',
            self::Personal => 'Personnel',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Professional => '#0d6efd',
            self::Personal => '#8e44ad',
        };
    }
}
