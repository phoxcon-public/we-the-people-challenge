<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Contact')]
class Contact extends Component
{
    public $name, $email, $subject, $message;
    public function sendMessage()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);
        Mail::raw($this->message, function ($message) {
            $message->to('admin@wethepeople.org')
                ->subject($this->subject);
        });
        $this->reset('name', 'email', 'subject', 'message');
    }
    public function render()
    {
        return view('livewire.contact');
    }
}
