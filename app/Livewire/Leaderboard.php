<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Leaderboard')]
class Leaderboard extends Component
{
    public function render()
    {
        return view('livewire.leaderboard');
    }
}
