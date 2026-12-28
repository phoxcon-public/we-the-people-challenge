<?php

namespace App\Livewire;

use App\Models\Story;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Challenge')]
class Challenge extends Component
{
    public function render()
    {
        return view('livewire.challenge', [
            'stories' => Story::latest()->take(3)->get()
        ]);
    }
}
