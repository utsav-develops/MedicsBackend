<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkSetting extends Model
{
     protected $fillable = [
        'id','staff-commisson','maximum_searching-time','booking-searching_radius','created_at','updated_at'
    ];
}
