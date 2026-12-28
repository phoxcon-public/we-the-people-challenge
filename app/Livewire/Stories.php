<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Story;
use Livewire\Attributes\Title;

#[Title('Stories')]
class Stories extends Component
{
    public function render()
    {
        return view('livewire.stories', [
            'stories' => Story::where('status', 'published')->latest()->take(6)->get()
        ]);
    }
}
