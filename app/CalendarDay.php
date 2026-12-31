<?php

namespace App;

use Carbon\CarbonImmutable;

class CalendarDay
{
    /**
     * Turn a "Y-m-d" route parameter into a day of 2027, or answer with a 404.
     */
    public static function fromRoute(string $date): CarbonImmutable
    {
        abort_unless(CarbonImmutable::canBeCreatedFromFormat($date, 'Y-m-d'), 404);

        $day = CarbonImmutable::createFromFormat('!Y-m-d', $date);

        abort_unless($day !== null && $day->toDateString() === $date && $day->year === 2027, 404);

        return $day;
    }
}
