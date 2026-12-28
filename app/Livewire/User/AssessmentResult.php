<?php

namespace App\Livewire\User;

use App\Models\UserAssessmentSubmission;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.user')]
#[Title('Assessment Result')]
class AssessmentResult extends Component
{
    public $scores;

    public function mount()
    {
        $this->scores = UserAssessmentSubmission::with('assessment')
            ->where('user_id', 2)
            ->get()
            ->groupBy(fn($item) => $item->assessment->category)
            ->map(function ($submissions) {
                return [
                    'earned_points' => $submissions->sum(function ($submission) {
                        return $submission->answer == 1
                            ? $submission->assessment->points
                            : 0;
                    }),
                    'total_points' => $submissions->sum(fn($submission) => $submission->assessment->points),
                    'percentage' => round(
                        (
                            $submissions->sum(fn($submission) => $submission->answer == 1 ? $submission->assessment->points : 0)
                            /
                            max($submissions->sum(fn($submission) => $submission->assessment->points), 1)
                        ) * 100,
                        2
                    ),
                ];
            });
       // dd($this->scores['Identity']);
    }

    public function render()
    {
        return view('livewire.user.assessment-result');
    }
}
