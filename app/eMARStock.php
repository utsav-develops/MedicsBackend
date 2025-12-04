<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class eMARStock extends Model
{
    protected $table = 'eMARStock';

    protected $fillable = [
        'MedicationID', 'CurrentStock', 'Threshold', 'LastRefillDate'
    ];

    public function medication()
    {
        return $this->belongsTo(eMAR::class, 'MedicationID', 'MedicationID');
    }
}
