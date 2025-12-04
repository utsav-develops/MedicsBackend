<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkplaceFavourite extends Model
{
     protected $fillable = [
        'id','workplace_id','address','lat','lng','created_at','updated_at'
    ];
}
