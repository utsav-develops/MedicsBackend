<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stop extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id','work_request_id', 'work_id', 'address', 'latitude', 'longitude','status'
    ];
}
