<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // If your table follows Laravel's naming convention, this line is optional
    protected $table = 'tasks';

    // The attributes that are mass assignable.
    protected $fillable = ['description', 'is_completed'];

    // Attribute casting
    protected $casts = [
        'is_completed' => 'boolean',
    ];

    // If you have timestamps (created_at and updated_at) and they follow
    // Laravel's naming convention, there's no need to specify them here.
    // However, if you don't use timestamps, you should disable them like this:
    // public $timestamps = false;
}
