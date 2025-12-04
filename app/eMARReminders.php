<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class eMARReminders extends Model
{
    protected $table = 'eMARReminders';

    protected $fillable = [
        'MedicationID', 'ReminderTime', 'IsActive'
    ];

    public function medication()
    {
        return $this->belongsTo(eMAR::class, 'MedicationID', 'MedicationID');
    }
}
