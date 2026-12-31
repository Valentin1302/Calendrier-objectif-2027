<?php

namespace Database\Factories;

use App\Models\Badge;
use App\Models\BadgeDay;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BadgeDay>
 */
class BadgeDayFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'badge_id' => Badge::factory(),
            'date' => '2027-01-11',
        ];
    }
}
