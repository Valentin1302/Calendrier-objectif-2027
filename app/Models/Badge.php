<?php

namespace App\Models;

use App\Models\Concerns\HasReadableTextColor;
use Database\Factories\BadgeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $name
 * @property string $icon
 * @property string $color
 * @property bool $is_default
 */
#[Fillable(['name', 'icon', 'color'])]
class Badge extends Model
{
    /** @use HasFactory<BadgeFactory> */
    use HasFactory, HasReadableTextColor;

    /**
     * @return HasMany<BadgeDay, $this>
     */
    public function days(): HasMany
    {
        return $this->hasMany(BadgeDay::class);
    }

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }
}
