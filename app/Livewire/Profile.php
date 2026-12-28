<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\User;

class Profile extends Component
{
    public User $user;
    public string $first_name, $last_name, $email, $country, $why_join, $new_password, $current_password;

    public function mount()
    {
        $this->user = Auth::user();
        $this->first_name = array_first(explode(' ', $this->user->name));
        $this->last_name = array_last(explode(' ', $this->user->name));
        $this->email = $this->user->email;
        $this->country = $this->user->country ?? '';
        $this->why_join = $this->user->reason ?? '';
    }

    public function updateProfile()
    {
        $this->validate([
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'country' => 'required|string|max:255',
            'why_join' => 'required|string|max:255',
            'new_password' => 'nullable|string|min:8',
            'current_password' => 'required|string|min:8|current_password:web',
        ]);
        $this->user->update([
            'first_name' => $this->first_name,
            'email' => $this->email,
            'country' => $this->country,
            'why_join' => $this->why_join,
        ]);
        if ($this->new_password) {
            $this->user->update([
                'password' => $this->new_password,
            ]);
        }
        $this->dispatch('success', ['message' => 'Profile Updated ']);
    }

    public function render()
    {
        return view('livewire.profile', [
            'countries' => json_decode(file_get_contents(storage_path('app/private/countries.json')), true)
        ])->layout('layouts.' . Auth::user()->role->layout())->title($this->user->name . ' Profile');
    }
}
