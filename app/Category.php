<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'CategoryID', 'CategoryName', 'CategoryIcon', 'CategoryColor'
    ];

    public function subcategories()
    {
        return $this->hasMany(SubCategory::class, 'CategoryID', 'CategoryID');
    }
}
