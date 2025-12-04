<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class MedicineIngredient extends Model
{
    protected $table = 'MedicineIngredients';
    protected $fillable = ['Name', 'ChemicalName', 'Description'];
}
