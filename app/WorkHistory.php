<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkHistory extends Model
{
     protected $fillable = [
        'id','work_id','workplace_id','staff_id','status','created_at','updated_at'
    ];
}
