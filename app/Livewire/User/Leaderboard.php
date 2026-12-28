<?php

namespace App\Livewire\User;

use App\Models\UserMission;
use Illuminate\Support\Facades\DB;
use App\Models\UserPoint;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Leaderboard')]
#[Layout('layouts.user')]
class Leaderboard extends Component
{
    public $top_three;
    public $all_ranks;
    public $user_rank;
    public $completed_mission;

    public function mount()
    {
        $this->top_three = UserPoint::query()
            ->with('user')
            ->select('user_id', DB::raw('SUM(points) as total_points'))
            ->groupBy('user_id')
            ->orderByDesc('total_points')
            ->limit(3)
            ->get();
        $this->all_ranks = UserPoint::query()
            ->with(['user.missions'])
            ->select('user_id', DB::raw('SUM(points) as total_points'))
            ->groupBy('user_id')
            ->orderByDesc('total_points')
            ->whereNotIn('user_id', $this->top_three->pluck('user_id'))
            ->get();

        $this->user_rank = $this->all_ranks->where('user_id', auth()->user()->id)->first();
        $this->completed_mission = UserMission::where(['user_id' => auth()->user()->id, 'status' => 'completed'])->count();
    }

    public function render()
    {
        return view('livewire.user.leaderboard');
    }
}
