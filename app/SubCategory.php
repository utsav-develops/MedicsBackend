<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $fillable = [
        'SubCategoryID', 'CategoryID', 'SubCategoryName', 'SubCategoryIcon'
    ];

    public function categoryItems()
    {
        return $this->hasMany(CategoryItem::class, 'SubCategoryID', 'SubCategoryID');
    }
}
