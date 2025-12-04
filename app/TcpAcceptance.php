<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
class TcpAcceptance extends Model
{
   
    protected $table = 'tcp_acceptance'; 
    protected $fillable = [
        'staff_id', // assuming this links to a staff user
        'workplace_id', // assuming this links to a workplace user
        'privacy_policy_id', // the ID of the accepted policy
        'accepted_at', // timestamp when the policy was accepted
        'status', // the status of the acceptance, e.g., accepted, declined, pending, etc.
    ];

public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function workplace()
    {
        return $this->belongsTo(User::class, 'workplace_id');
    }

    public function privacyPolicy()
    {
        return $this->belongsTo(PrivacyPolicy::class, 'privacy_policy_id');
    }
}