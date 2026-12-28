<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Badge extends Model
{
    protected $fillable = ['name', 'icon', 'on_points'];

    public function getIconUrlAttribute()
    {
        return Storage::url($this->icon);
    }
}
