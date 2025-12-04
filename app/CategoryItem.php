<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoryItem extends Model
{
    protected $fillable = [
        'ItemID', 'SubCategoryID', 'ItemName', 'Details'
    ];

    public function categoryItemOptions()
    {
        return $this->hasMany(CategoryItemOption::class, 'ItemID', 'ItemID');
    }
}
