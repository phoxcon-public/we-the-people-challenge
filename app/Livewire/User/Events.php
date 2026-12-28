<?php

namespace App\Livewire\User;

use App\Models\Event;
use App\Models\UserEventRegistration;
use Livewire\Attributes\Title;
use Livewire\Component;

#[\Livewire\Attributes\Layout('layouts.user')]
#[Title('Events')]
class Events extends Component
{
    public $skip = 1;

    public function register($eventId)
    {
        if (UserEventRegistration::where('user_id', auth()->id())->where('event_id', $eventId)->exists()) {
            $this->dispatch('error', ['message' => 'You are already registered for this event']);
            return;
        }
        $event = Event::find($eventId);
        if ($event->fees == 0) {
            UserEventRegistration::create([
                'user_id' => auth()->id(),
                'event_id' => $eventId
            ]);
            $this->dispatch('success', ['message' => 'You have successfully registered for the event']);
        } else {
            // payment logic here 
        }
    }

    public function render()
    {
        return view('livewire.user.events', [
            'upcomingEvent' => Event::where('date', '>=', today())->oldest('date')->first(),
            'allEvents' => Event::where('date', '>=', today())->skip($this->skip)->take(3)->oldest('date')->get(),
            'scheduled' => UserEventRegistration::where('user_id', auth()->id())->get()
        ]);
    }

    public function loadMore()
    {
        $this->skip += 3;
    }
}
