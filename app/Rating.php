<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
     protected $fillable = [
        'id','work_id','workplace_id','staff_id','rating','feedback','created_at','updated_at'
    ];
}
