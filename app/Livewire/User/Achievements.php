<?php

namespace App\Livewire\User;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Achievements')]
#[Layout('layouts.user')]
class Achievements extends Component
{
    public function render()
    {
        return view('livewire.user.achievements');
    }
}
