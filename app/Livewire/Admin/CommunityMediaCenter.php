<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.adminnew')]
class CommunityMediaCenter extends Component
{
    public function render()
    {
        return view('livewire.admin.community-media-center');
    }
}
