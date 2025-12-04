<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkCancellation extends Model
{
    protected $fillable = [
        'id', 'work_id', 'reason_id', 'cancelled_by', 'created_at','updated_at'
    ];
}
