<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkplacePromoHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'workplace_id', 'promo_id',
    ];
}
