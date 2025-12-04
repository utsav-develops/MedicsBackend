<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffWithdrawal extends Model
{
    protected $fillable = [
        'id', 'staff_id', 'amount','reference_proof','reference_no','status'
    ];
}
