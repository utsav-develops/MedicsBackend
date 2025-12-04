<?php
// Medication.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    protected $table = 'Medications';
    protected $primaryKey = 'MedicationID';
    public $timestamps = false;

    protected $fillable = [
        'MedicationName', 'Route', 'Dose', 'Indications', 'SecondChoice', 'CategoryID', 'SubCategoryID', 'IngredientID'
    ];
}
