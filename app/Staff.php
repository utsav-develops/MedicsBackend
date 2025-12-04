<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models\StaffHiringRequest;

class Staff extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'staffs'; // Specify the table name here

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name', 'last_name', 'phone_number', 'phone_with_code', 'email', 
        'password', 'date_of_birth', 'licence_number', 'fcm_token', 'overall_ratings', 
        'no_of_ratings', 'shared_booking_status', 'status', 'id_proof_status', 
        'referral_code', 'refered_by', 'staff_hiring_status', 'is_manager', 'branch_id'
    ];

    /**
     * Get the full name of the staff member.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the branch that the staff member belongs to.
     */
    public function branch()
    {
        return $this->belongsTo('App\Branch', 'branch_id');
    }

    

    /**
     * Get the admin of the branch the staff member belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOneThrough
     */
    public function branchAdmin()
    {
        return $this->hasOneThrough('App\AdminUser', 'App\Branch', 'id', 'id', 'branch_id', 'admin_id');
    }

    
    public function staffHiringRequests()
    {
        return $this->belongsToMany(StaffHiringRequest::class, 'staff_hiring_request_staffs', 'staff_id', 'staff_hiring_request_id');
    }
}