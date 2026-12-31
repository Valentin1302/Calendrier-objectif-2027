<?php

namespace App;

enum ActivityStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';
    case Postponed = 'postponed';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'À faire',
            self::InProgress => 'En cours',
            self::Done => 'Terminé',
            self::Postponed => 'Reporté',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Todo => 'text-bg-secondary',
            self::InProgress => 'text-bg-warning',
            self::Done => 'text-bg-success',
            self::Postponed => 'text-bg-dark',
        };
    }
}
