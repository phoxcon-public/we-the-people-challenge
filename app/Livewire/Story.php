<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Story as StoryModel;

class Story extends Component
{
    public $story;

    public function mount($slug)
    {
        $this->story = StoryModel::bySlug($slug)->first();
    }



    public function render()
    {
        return view('livewire.story')->title(ucfirst($this->story->title));
    }
}
