<?php

namespace App\Livewire\Admin;

use App\Livewire\Traits\ModalInterActions;
use App\Models\Event;

use Illuminate\Support\Facades\File;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Events')]
class Events extends Component
{
    use WithPagination, WithFileUploads, ModalInterActions;
    public $title, $description, $date, $time, $image, $location, $intransit;

    public function store()
    {
        $this->validate([
            'title' => 'required',
            'description' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'image' => $this->intransit ? 'nullable|image' : 'required|image',
            'location' => 'required',
        ]);
        if ($this->intransit) {
            $event = $this->intransit;
        } else {
            $event = new Event();
        }

        $event->title = $this->title;
        $event->description = $this->description;
        $event->date = $this->date;
        $event->time = $this->time;
        if ($this->image) {
            $event->image = $this->image->store('events', 'public');
        }
        $event->location = $this->location;
        $event->save();

        $this->closeModal();
        $this->dispatch('success', ['message' => 'Event ' . ($this->intransit ? 'updated' : 'created') . ' successfully']);
    }

    public function editEvent(Event $id)
    {
        $this->intransit = $id;
        $this->title = $id->title;
        $this->description = $id->description;
        $this->date = $id->date->format('Y-m-d');
        $this->time = $id->time;
        $this->location = $id->location;
        $this->openModal();
    }

    public function deleteEvent(Event $id)
    {
        File::delete(storage_path('app/public/' . $id->image));
        $id->delete();
        $this->dispatch('success', ['message' => 'Event deleted successfully']);
    }

    public function render()
    {
        return view('livewire.admin.events', [
            'events' => Event::latest()->paginate()
        ]);
    }
}
