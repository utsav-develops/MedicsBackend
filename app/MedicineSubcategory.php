<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MedicineSubcategory extends Model
{
    protected $table = 'MedicineSubcategories';
    protected $fillable = ['CategoryID', 'SubCategoryName', 'Description'];
}
