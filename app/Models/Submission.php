<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    protected $table = 'submissions';

    protected $guarded = ['id'];

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }
}
