<?php

namespace App;

class Duration
{
    public static function format(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        if ($hours === 0) {
            return "{$rest} min";
        }

        return $rest === 0 ? "{$hours}h" : sprintf('%dh%02d', $hours, $rest);
    }
}
