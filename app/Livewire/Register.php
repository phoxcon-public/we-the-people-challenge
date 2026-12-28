<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Register')]

class Register extends Component
{
    public $first_name;
    public $last_name;
    public $email;
    public $origin;
    public $password;
    public $password_confirmation;
    public $reason_for_joining;



    public function register()
    {
        $this->validate([
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'origin' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'reason_for_joining' => 'required|string|max:255',
        ]);

        $user = User::create([
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'country' => $this->origin,
            'password' => $this->password,
            'reason' => $this->reason_for_joining,

        ]);
        Auth::login($user);
        return redirect()->route('assessment');
    }

    public function render()
    {
        return view('livewire.register', [
            'countries' => json_decode(file_get_contents(storage_path('app/private/countries.json')), true),
        ]);
    }
}
