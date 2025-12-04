<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffCheckin extends Model
{
     protected $fillable = [
        'id','staff_id','checkin_time','checkout_time','totalhours','created_at','updated_at'
    ];
}
