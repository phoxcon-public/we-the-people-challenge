<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Title('Donations')]
#[Layout('layouts.user')]
class Donations extends Component
{
    public function render()
    {
        return view('livewire.user.donations');
    }
}
