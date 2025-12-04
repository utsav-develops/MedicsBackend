<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $connection = 'mysql_secondary';
    protected $table = 'Categories';
    protected $primaryKey = 'CategoryID';
    public $timestamps = false;

    // Add CategoryColor to fillable properties
    protected $fillable = [
        'CategoryName', 
        'CategoryIcon', 
        'CategoryColor' // Add the new column here
    ];

    public function subcategories()
    {
        return $this->hasMany(SubCategory::class, 'CategoryID');
    }

    public function items()
    {
        return $this->hasManyThrough(CategoryItem::class, SubCategory::class, 'CategoryID', 'SubCategoryID');
    }
}
