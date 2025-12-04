<?php


namespace App;

use Illuminate\Database\Eloquent\Model;

class eMAR extends Model
{
    protected $table = 'eMAR';

    protected $fillable = [
        'ServiceUserID', 'MedicationName', 'Dosage', 'Frequency', 'StartDate', 'EndDate', 'AdministrationTime', 'Route', 'AdminConfirmed', 'AdministeredBy', 'CategoryID', 'SubCategoryID', 'Indications', 'Contraindications', 'SideEffects', 'Interactions'
    ];

    public function serviceUser()
    {
        return $this->belongsTo(ServiceUser::class, 'ServiceUserID', 'ServiceUserID');
    }

    public function administeredBy()
    {
        return $this->belongsTo(Caregiver::class, 'AdministeredBy', 'CaregiverID');
    }

    public function category()
    {
        return $this->belongsTo(MedicineCategories::class, 'CategoryID', 'CategoryID');
    }

    public function subCategory()
    {
        return $this->belongsTo(MedicineSubcategories::class, 'SubCategoryID', 'SubCategoryID');
    }

    public function ingredient()
    {
        return $this->belongsTo(MedicineIngredients::class, 'IngredientID', 'IngredientID');
    }
}
