<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedStory extends Model
{
    protected $table = 'saved_stories';

    protected $guarded = ['id'];
}
