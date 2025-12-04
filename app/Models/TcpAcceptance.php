<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TcpAcceptance extends Model
{
    protected $fillable = [
        'staff_id', // assuming this links to a staff user
        'workplace_id', // assuming this links to a workplace user
        'privacy_policy_id', // the ID of the accepted policy
        'accepted_at', // timestamp when the policy was accepted
        'status', // the status of the acceptance, e.g., accepted, declined, pending, etc.
    ];
}
