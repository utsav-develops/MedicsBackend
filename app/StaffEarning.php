<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffEarning extends Model
{
    protected $fillable = [
        'id', 'work_id', 'order_id', 'staff_id','amount','created_at','updated_at'
    ];
}
