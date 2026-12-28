<?php

namespace App\Livewire\Admin;

use App\Livewire\Traits\ModalInterActions;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Sponsor;
use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;

#[Title('Sponsors')]
#[Layout('layouts.admin')]
class Sponsers extends Component
{
    use WithPagination, ModalInterActions, WithFileUploads;

    public $name, $description, $type, $logo, $intransit;

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => ['required', Rule::enum(\App\Enums\SponsorType::class)],
            'logo' =>  $this->intransit ? 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048' : 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($this->intransit) {
            $sponsor = $this->intransit;
            $message = 'Sponsor updated successfully';
        } else {
            $sponsor = new Sponsor();
            $message = 'Sponsor created successfully';
        }
        $sponsor->name = $this->name;
        $sponsor->description = $this->description;
        $sponsor->type = $this->type;
        if ($this->logo) {
            $sponsor->logo = $this->logo->store('sponsors', 'public');
        }
        $sponsor->save();

        $this->closeModal();
        $this->dispatch('success', ['message' => $message]);
    }

    public function editSponsor($id)
    {
        $this->intransit = Sponsor::find($id);
        $this->name = $this->intransit->name;
        $this->description = $this->intransit->description;
        $this->type = $this->intransit->type;
        $this->openModal();
    }

    public function deleteSponsor($id)
    {
        $sponsor = Sponsor::find($id);
        File::delete($sponsor->logo_url);
        $sponsor->delete();
        $this->dispatch('info', ['message' => 'Sponsor deleted successfully']);
    }

    public function render()
    {
        return view('livewire.admin.sponsers', [
            'sponsors' => Sponsor::paginate(10)
        ]);
    }
}
