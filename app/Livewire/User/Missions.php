<?php

namespace App\Livewire\User;

use App\Enums\MissionStatus;
use App\Models\Mission;
use App\Models\UserMission;
use App\Models\UserPoint;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Title('Missions')]
#[Layout('layouts.user')]
class Missions extends Component
{
    public $skip = 1;
    public $rank = 0, $points = 0;
    public function mount()
    {
        $userId = auth()->id();

        $this->points = DB::table('user_points')
            ->where('user_id', $userId)
            ->sum('points');

        $this->rank = DB::table('user_points')
            ->select('user_id', DB::raw('SUM(points) as total_points'))
            ->groupBy('user_id')
            ->havingRaw('SUM(points) > ?', [$this->points])
            ->count() + 1;
    }

    public function startMission($missionId)
    {
        UserMission::create([
            'user_id' => auth()->id(),
            'mission_id' => $missionId,
            'status' => MissionStatus::Started
        ]);
        $this->dispatch('success', ['message' => 'Mission has been started']);
    }

    public function updateMission($missionId, MissionStatus $status)
    {
        $mission = Mission::find($missionId);
        // dd($mission);
        UserMission::where('id', $missionId)->update([
            'status' => $status
        ]);
        if ($status == MissionStatus::Completed) {
            UserPoint::create([
                'pointable_type' => 'App\Models\Mission',
                'pointable_id' => $missionId,
                'user_id' => auth()->id(),
                'points' => $mission->points,
            ]);
        }
        $this->dispatch('success', ['message' => 'Mission has been updated']);
    }

    public function render()
    {
        return view('livewire.user.missions', [
            'upcoming_mission' => Mission::notStarted()->first(),
            'all_missions' => Mission::notStarted()->skip($this->skip)->limit(5)->get(),
            'myMissions' => UserMission::where('user_id', auth()->id())->get()
        ]);
    }
}
