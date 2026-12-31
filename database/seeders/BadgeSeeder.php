<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['École', '🎓', '#6f42c1'],
            ['Entreprise', '💼', '#0d6efd'],
            ['Congés', '🌴', '#198754'],
            ['Télétravail', '🏠', '#20c997'],
            ['Absence', '🤒', '#dc3545'],
            ['Jour spécial', '🎉', '#fd7e14'],
            ['Objectif atteint', '🎯', '#ffc107'],
        ];

        foreach ($badges as [$name, $icon, $color]) {
            Badge::query()->firstOrCreate(['name' => $name], [
                'icon' => $icon,
                'color' => $color,
            ])->forceFill(['is_default' => true])->save();
        }
    }
}
