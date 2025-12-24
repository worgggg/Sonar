<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'avatar_path',
    ];

    public function tracks()
    {
        return $this->hasMany(Track::class);
    }
}
