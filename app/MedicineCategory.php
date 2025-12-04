<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class MedicineCategory extends Model
{
    protected $table = 'MedicineCategories';
    protected $fillable = ['CategoryName', 'Description'];
}
