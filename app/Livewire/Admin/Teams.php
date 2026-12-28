<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.adminnew')]
class Teams extends Component
{
    public function render()
    {
        return view('livewire.admin.teams');
    }
}
