<?php

namespace App\Livewire\Admin;

use App\Livewire\Traits\ModalInterActions;
use App\Models\Mission;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.adminnew')]
#[Title('Missions')]
class Missions extends Component
{

    use WithPagination, WithFileUploads, ModalInterActions;
    public $title, $description, $points, $image, $intransit;

    public function store()
    {
        $this->validate([
            'title' => 'required',
            'description' => 'required',
            'points' => 'required|numeric',
            'image' => $this->intransit ? 'nullable|image' : 'required|image',
        ]);
        if ($this->intransit) {
            $mission = $this->intransit;
        } else {
            $mission = new Mission();
        }
        $mission->title = $this->title;
        $mission->description = $this->description;
        $mission->points = $this->points;
        if ($this->image) {
            $mission->image = $this->image->store('missions', 'public');
        }
        $mission->save();


        $this->closeModal();
        $this->dispatch('success', ['message' => 'Mission saved successfully']);
    }

    public function editMission($id)
    {
        $this->intransit = Mission::find($id);
        $this->title = $this->intransit->title;
        $this->description = $this->intransit->description;
        $this->points = $this->intransit->points;
        $this->openModal();
    }

    public function deleteMission(Mission $mission)
    {
        $mission->delete();
        $this->dispatch('success', ['message' => 'Mission deleted successfully']);
    }


    public function render()
    {
        return view('livewire.admin.missions', [
            'missions' => Mission::latest()->paginate(10)
        ]);
    }
}
