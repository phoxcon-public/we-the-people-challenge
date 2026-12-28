<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Story extends Model
{
    protected $fillable = [
        'title',
        'content',
        'image',
        'status',
    ];

    protected $casts = [
        'status' => \App\Enums\PostStatus::class,
    ];

    public function getImageUrlAttribute()
    {
        return Storage::url($this->image);
    }

    public function getShortContentAttribute()
    {
        return Str::limit(strip_tags($this->content), 100);
    }

    public function getSlugAttribute()
    {
        return Str::slug($this->title) . '-' . $this->id;
    }

    public function scopeBySlug($query, $slug)
    {
        $id = array_last(explode('-', $slug));
        return $query->where('id', $id);
    }
}
