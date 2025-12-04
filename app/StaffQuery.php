<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffQuery extends Model
{
    protected $fillable = [
        'id', 'first_name','last_name','phone_number','email', 'description','status'
    ];
}
