<?php

namespace App\Livewire\User;

use Livewire\Attributes\Title;
use Livewire\Component;

#[\Livewire\Attributes\Layout('layouts.user')]
#[Title('Messages')]
class Messages extends Component
{
    public function render()
    {
        return view('livewire.user.messages');
    }
}
