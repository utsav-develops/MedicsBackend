<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NestedOption extends Model
{
    protected $fillable = [
        'NestedOptionID', 'ParentOptionID', 'NestedOptionText'
    ];
}
