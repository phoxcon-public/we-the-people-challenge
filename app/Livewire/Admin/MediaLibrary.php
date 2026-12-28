<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.adminnew')]
class MediaLibrary extends Component
{
    public function render()
    {
        return view('livewire.admin.media-library');
    }
}
