<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileOnboardingProgress extends Model
{
    protected $guarded = [];

    protected $casts = ['payload' => 'array', 'completed' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
