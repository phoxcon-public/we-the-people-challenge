<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

#[\Livewire\Attributes\Layout('layouts.adminnew')]
#[\Livewire\Attributes\Title('Users')]
class Users extends Component
{
    use WithPagination;

    public function changeStatus($userId, $status)
    {
        $user = User::find($userId);
        $user->status = $status;
        $user->save();
        $this->dispatch('success', ['message' => 'User status changed successfully']);
    }

    public function render()
    {
        return view('livewire.admin.users', [
            'users' => User::where('role', 'user')->paginate(10)
        ]);
    }
}
