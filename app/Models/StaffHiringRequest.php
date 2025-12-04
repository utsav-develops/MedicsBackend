<?php

namespace App\Models;
use App\Staff;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffHiringRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'workplace_id', 'staffs', 'pickup_location', 'pickup_date', 'pickup_time', 'pickup_lat', 'pickup_lng', 
        'drop_location', 'drop_date', 'drop_time', 'drop_lat', 'drop_lng', 'zone', 'tax', 
        'sub_total', 'total', 'payment_method', 'status'
    ];

    // Accessor to decode staffs JSON
    public function getStaffsAttribute($value)
    {
        return json_decode($value, true);
    }

    // Helper function to get staff names
    public function getStaffNamesAttribute()
    {
        $staff_ids = $this->staffs;
        return Staff::whereIn('id', $staff_ids)->pluck('first_name');
    }

}
