<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffWalletHistory extends Model
{
    protected $fillable = [
        'id', 'staff_id', 'type','message','message_ar','amount','created_at','updated_at'
    ];
}
