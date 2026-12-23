<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interest extends Model
{
    protected $guarded = [];

    protected $casts = ['active' => 'boolean'];

    public function profiles()
    {
        return $this->belongsToMany(UserProfile::class, 'discover_interests');
    }
}
