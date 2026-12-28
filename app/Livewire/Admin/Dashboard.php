<?php

namespace App\Livewire\Admin;

use Livewire\Component;

#[\Livewire\Attributes\Layout('layouts.admin')]
#[\Livewire\Attributes\Title('Admin Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
