<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $connection = 'mysql_secondary';
    protected $table = 'SubCategories';
    protected $primaryKey = 'SubCategoryID';
    public $timestamps = false;

    protected $fillable = [
        'CategoryID',
        'SubCategoryName',
        'SubCategoryIcon'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'CategoryID');
    }

    // Accessor to get the category color from the parent category
    public function getCategoryColorAttribute()
    {
        return $this->category ? $this->category->CategoryColor : null;
    }

    public function items()
    {
        return $this->hasMany(CategoryItem::class, 'SubCategoryID', 'SubCategoryID');
    }
}
