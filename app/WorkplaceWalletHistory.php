<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkplaceWalletHistory extends Model
{
    protected $fillable = [
        'id', 'workplace_id','type', 'message','message_ar', 'amount', 'transaction_type', 'created_at', 'updated_at'
    ];
}
