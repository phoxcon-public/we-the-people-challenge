<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Title('Badges')]
#[Layout('layouts.admin')]
class Badges extends Component
{
    use WithPagination, WithFileUploads;
    public function render()
    {
        return view('livewire.admin.badges', [
            'badges' => \App\Models\Badge::paginate()
        ]);
    }
}
