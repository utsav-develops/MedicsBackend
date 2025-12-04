<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkplaceSosContact extends Model
{
    protected $fillable = [
        'id','workplace_id','name','phone_number','status'
    ];
}
