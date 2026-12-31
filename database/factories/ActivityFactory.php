<?php

namespace Database\Factories;

use App\ActivityStatus;
use App\Models\Activity;
use App\Space;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'space' => Space::Professional,
            'date' => '2027-01-11',
            'starts_at' => '09:00',
            'ends_at' => '12:00',
            'title' => fake()->sentence(3),
            'status' => ActivityStatus::Todo,
            'is_planned' => true,
        ];
    }

    public function personal(): static
    {
        return $this->state(['space' => Space::Personal]);
    }

    public function done(): static
    {
        return $this->state(['status' => ActivityStatus::Done]);
    }
}
