<?php

namespace Database\Seeders;

use App\Models\Mission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i <= 50; $i++) {
            Mission::create([
                'title' => fake()->sentence(3),
                'description' => fake()->paragraph(3),
                'image' => 'https://via.placeholder.com/150',
                'points' => rand(100, 1000),
            ]);
        }
    }
}
