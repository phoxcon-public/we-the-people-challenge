<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Framework')]
class Framework extends Component
{
    public function render()
    {
        return view('livewire.framework');
    }
}
