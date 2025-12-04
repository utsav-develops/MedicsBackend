<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffRecharge extends Model
{
     protected $fillable = [
        'id','staff_id','amount','created_at','updated_at'
    ];
}
