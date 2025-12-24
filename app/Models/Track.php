<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    protected $fillable = [
        'artist_id',
        'title',
        'audio_path',
        'cover_path',
        'plays',
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function likedBy()
    {
        return $this->belongsToMany(\App\Models\User::class, 'likes')->withTimestamps();
    }
}
