<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Sterwads')]
class Stewards extends Component
{
    public function render()
    {
        return view('livewire.stewards');
    }
}
