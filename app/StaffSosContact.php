<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffSosContact extends Model
{
    protected $fillable = [
        'id','staff_id','name','phone_number','status'
    ];
}
