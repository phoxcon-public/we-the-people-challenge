<?php

namespace App\Livewire\Admin;

use App\Livewire\Traits\ModalInterActions;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Story;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class Stories extends Component
{
    use WithPagination, WithFileUploads, ModalInterActions;
    public $title;
    public $content;
    public $cover_image, $intransit;

    public function store($status)
    {
        $this->validate([
            'title' => 'required',
            'content' => 'required',
            'cover_image' => $this->intransit ? 'nullable|image' : 'required|image',
        ], [
            'cover_image.required' => 'Cover image is required',
        ]);
        if ($this->intransit) {
            $story = $this->intransit;
            $message = 'Story updated successfully';
        } else {
            $story = new Story();
            $message = 'Story saved successfully';
        }

        $story->title = $this->title;
        $story->content = $this->content;
        $story->status = $status;
        if ($this->cover_image) {
            $story->image = $this->cover_image->store('stories', 'public');
        }
        $story->save();
        $this->closeModal();
        $this->dispatch('info', ['message' => $message]);
    }

    public function editStory($id)
    {
        $this->intransit = Story::find($id);
        $this->title = $this->intransit->title;
        $this->content = $this->intransit->content;
        $this->dispatch('content-updated');
        $this->openModal();
    }

    public function deleteStory($id)
    {
        $story = Story::find($id);
        File::delete($story->image_url);
        $story->delete();
        $this->dispatch('info', ['message' => 'Story deleted successfully']);
    }


    public function render()
    {
        return view('livewire.admin.stories', [
            'stories' => Story::latest()->paginate(10),
            'totalStories' => Story::all('id', 'status'),
        ])->layout('layouts.' . Auth::user()->role->layout())->title('Stories');
    }
}
