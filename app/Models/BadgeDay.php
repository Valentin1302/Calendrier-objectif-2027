<?php

namespace App\Models;

use App\Models\Concerns\HasCalendarDate;
use Carbon\CarbonImmutable;
use Database\Factories\BadgeDayFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $badge_id
 * @property CarbonImmutable $date
 * @property-read Badge $badge
 */
#[Fillable(['badge_id', 'date'])]
class BadgeDay extends Model
{
    /** @use HasFactory<BadgeDayFactory> */
    use HasCalendarDate, HasFactory;

    /**
     * @return BelongsTo<Badge, $this>
     */
    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class);
    }
}
