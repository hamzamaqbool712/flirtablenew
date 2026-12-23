<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscoverContactMethod extends Model
{
    protected $guarded = [];

    protected $casts = ['value' => 'encrypted', 'visible' => 'boolean'];

    public function profile()
    {
        return $this->belongsTo(UserProfile::class, 'user_profile_id');
    }
}
