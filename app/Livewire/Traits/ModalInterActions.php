<?php

namespace App\Livewire\Traits;

trait ModalInterActions
{
    public bool $showModal = false;

    public function closeModal()
    {
        $this->reset();
        $this->resetErrorBag();
        $this->showModal = false;
    }

    public function openModal()
    {
        $this->showModal = true;
    }
}
