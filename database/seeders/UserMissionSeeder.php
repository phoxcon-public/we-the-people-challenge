<?php

namespace Database\Seeders;

use App\Enums\MissionStatus;
use App\Models\Mission;
use App\Models\User;
use App\Models\UserMission;
use Illuminate\Database\Seeder;


class UserMissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 200; $i++) {
            $user = User::all()->random();
            $mission = Mission::all()->random();
            UserMission::create([
                'user_id' => $user->id,
                'mission_id' => $mission->id,
                'status' => MissionStatus::cases()[array_rand(MissionStatus::cases())],
            ]);
            $mission->userPoints()->create([
                'user_id' => $user->id,
                'points' => $mission->points,
            ]);
        }
    }
}
