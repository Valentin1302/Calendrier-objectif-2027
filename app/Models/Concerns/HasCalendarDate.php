<?php

namespace App\Models\Concerns;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use UnexpectedValueException;

trait HasCalendarDate
{
    /**
     * Store the day as "Y-m-d" (without time) so that date comparisons stay exact in SQLite.
     *
     * @return Attribute<CarbonImmutable, DateTimeInterface|string>
     */
    protected function date(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value): CarbonImmutable => is_string($value)
                ? CarbonImmutable::parse($value)
                : throw new UnexpectedValueException('A calendar date is required.'),
            set: fn (DateTimeInterface|string $value): string => CarbonImmutable::parse($value)->toDateString(),
        );
    }
}
