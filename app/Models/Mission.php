<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Mission extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'points'
    ];

    public function getImageUrlAttribute()
    {
        return Storage::url($this->image);
    }

    public function scopeNotStarted($query)
    {
        return $query->whereDoesntHave('userMissions', function ($query) {
            $query->where('user_id', auth()->id());
        });
    }

    public function userMissions()
    {
        return $this->hasMany(UserMission::class);
    }

    public function userPoints()
    {
        return $this->morphMany(UserPoint::class, 'pointable');
    }
}
