<?php

namespace App\Livewire\User;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Assessment;
use App\Models\UserAssessmentSubmission;

#[Layout('layouts.user')]
#[Title('Assesment')]
class Assesment extends Component
{
    public $all_assessments;
    public string $category, $question;
    public int $question_id, $question_number;

    public function mount()
    {
        $this->question_number = 1;
        $this->all_assessments = Assessment::all();
        $this->category = $this->all_assessments->first()->category;
        $this->question = $this->all_assessments->first()->question;
        $this->question_id = $this->all_assessments->first()->id;
    }

    public function submitAnswer($answer)
    {
        UserAssessmentSubmission::create([
            'user_id' => auth()->id(),
            'assessment_id' => $this->question_id,
            'answer' => $answer,
        ]);
        $this->question_number++;
        if ($this->question_number > $this->all_assessments->count()) {
            return redirect()->route('assessment-result');
        }

        $this->category = $this->all_assessments->where('id', '>', $this->question_id)->first()->category;
        $this->question = $this->all_assessments->where('id', '>', $this->question_id)->first()->question;
        $this->question_id = $this->all_assessments->where('id', '>', $this->question_id)->first()->id;
    }

    public function render()
    {
        return view('livewire.user.assesment');
    }
}
