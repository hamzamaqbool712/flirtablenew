<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactProfile extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return ['whatsapp_number' => 'encrypted', 'phone_number' => 'encrypted', 'whatsapp_enabled' => 'boolean', 'phone_enabled' => 'boolean', 'show_in_directory' => 'boolean', 'consent_given_at' => 'datetime'];
    }
}
