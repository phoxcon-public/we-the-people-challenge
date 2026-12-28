<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.adminnew')]
class MissonApproval extends Component
{
    public function render()
    {
        return view('livewire.admin.misson-approval');
    }
}
