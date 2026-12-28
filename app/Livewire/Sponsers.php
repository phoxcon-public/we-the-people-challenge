<?php

namespace App\Livewire;

use Livewire\Component;
use App\Enums\SponsorType;
use App\Enums\EntityStatus;
use App\Models\Sponsor;
use Livewire\Attributes\Title;

#[Title('Sponsors')]
class Sponsers extends Component
{
    public $sponsorList = [];

    public function mount()
    {
        foreach (SponsorType::cases() as $sponserType) {
            $this->sponsorList[$sponserType->value]['title'] = $sponserType->label();
            $this->sponsorList[$sponserType->value]['icon'] = $sponserType->icon();
            $this->sponsorList[$sponserType->value]['data'] = Sponsor::where('type', $sponserType)->where('status', EntityStatus::ACTIVE)->get();
        }

        // dd($this->sponsorList);
    }

    public function render()
    {
        return view('livewire.sponsers');
    }
}
