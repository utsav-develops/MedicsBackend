<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffWorkRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'staff_id','work_request_id','status','created_at', 'updated_at'
    ];
}
