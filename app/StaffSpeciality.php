<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StaffSpeciality extends Model
{
     protected $fillable = [
        'id','staff_id','speciality_type','brand','color','speciality_name','speciality_number','status','created_at','updated_at','speciality_image_status'
    ];
}
