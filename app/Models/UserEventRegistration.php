<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserEventRegistration extends Model
{
    protected $fillable = ['user_id', 'event_id'];

    public function Event()
    {
        return $this->belongsTo(Event::class);
    }
}
