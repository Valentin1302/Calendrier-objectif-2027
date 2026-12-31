<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * No account is seeded: create yours with "php artisan app:user".
     */
    public function run(): void
    {
        $this->call([BadgeSeeder::class, WorkTypeSeeder::class]);
    }
}
