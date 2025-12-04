<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffTip extends Model
{
    use HasFactory;
    protected $fillable = [
        'workplace_id', 'work_id', 'staff_id', 'tip', 'tip_mode', 'created_at', 'updated_at'
    ];
}
