<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'image',
        'location'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function getImageUrlAttribute()
    {
        return Storage::url($this->image);
    }
}
