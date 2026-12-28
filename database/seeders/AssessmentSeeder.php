<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assessments = [
            [
                'category' => 'Identity',
                'question' => 'Do you know your purpose?',
                'points' => 25,
                
            ],
            [
                'category' => 'Identity',
                'question' => 'Do you know your strengths?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category' => 'Identity',
                'question' => 'Do you know your weaknesses?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category' => 'Identity',
                'question' => 'Do you know what motivates you?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),

            ],
            [
                'category' => 'Leadership',
                'question' => 'Do people follow your example?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Leadership',
                'question' => 'Can you lead a team?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Leadership',
                'question' => 'Can you resolve conflict?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Leadership',
                'question' => 'Can you communicate clearly?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Discipline',
                'question' => 'Do you finish what you start?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Discipline',
                'question' => 'Can you keep commitments?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Discipline',
                'question' => 'Do you manage your time well?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Discipline',
                'question' => 'Can you work without supervision?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Stewardship',
                'question' => 'Do you serve others?',
                'points' => 25,
            ],
            [
                'category' => 'Stewardship',
                'question' => 'Do you volunteer?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Stewardship',
                'question' => 'Do you improve your community?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Stewardship',
                'question' => 'Do you care for resources responsibly?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Innovation',
                'question' => 'Do you solve problems?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Innovation',
                'question' => 'Do you create solutions?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Innovation',
                'question' => 'Do you build systems?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Innovation',
                'question' => 'Do you improve existing processes?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Community',
                'question' => 'Do you work well with others?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Community',
                'question' => 'Do you mentor others?',
                'points' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'Community',
                'question' => 'Do you contribute to projects?',
                'points' => 25,

            ],
        ];

        \App\Models\Assessment::insert($assessments);
    }
}
