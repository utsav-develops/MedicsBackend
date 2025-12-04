<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffHiringRequestStaffs extends Model
{
    use HasFactory;

    protected $table = 'staff_hiring_request_staffs'; // Make sure this matches your table name
    protected $fillable = ['staff_hiring_request_id', 'staff_id'];

    public $timestamps = false; // Disable timestamps if not needed
}
