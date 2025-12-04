<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryItem extends Model
{
    protected $connection = 'mysql_secondary';
    protected $table = 'CategoryItems';
    protected $primaryKey = 'ItemID';
    public $timestamps = false;

    protected $fillable = [
        'SubCategoryID',
        'ItemName',
        'Details'
    ];

    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'SubCategoryID');
    }

    public function options()
    {
        return $this->hasMany(CategoryItemOption::class, 'ItemID');
    }

    // Accessor to get the category color from the parent category via subcategory
    public function getCategoryColorAttribute()
    {
        return $this->subcategory ? $this->subcategory->category->CategoryColor : null;
    }
}
