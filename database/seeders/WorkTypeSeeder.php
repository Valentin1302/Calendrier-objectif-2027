<?php

namespace Database\Seeders;

use App\Models\WorkType;
use Illuminate\Database\Seeder;

class WorkTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Développement', 'Test', 'Correction de bugs', 'Backlog', 'Réunion', 'Documentation', 'Formation'] as $name) {
            WorkType::query()->firstOrCreate(['name' => $name]);
        }
    }
}
