<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;


class Sponsor extends Model
{

    protected $fillable = [
        'name',
        'logo',
        'type',
        'status',
    ];

    public function casts()
    {
        return [
            'type' => \App\Enums\SponsorType::class,
            'status' => \App\Enums\EntityStatus::class,
        ];
    }

    public function getLogoUrlAttribute()
    {
        return Storage::url($this->logo);
    }
}
