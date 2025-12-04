<?php

// app/UserCategorySelection.php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserCategorySelection extends Model
{
    protected $connection = 'secondary'; // Specify the secondary database connection
    protected $table = 'UserCategorySelections';
    protected $primaryKey = 'SelectionID';
    public $timestamps = false;

    protected $fillable = [
        'UserID', 'CategoryID', 'SubCategoryID', 'ItemID', 'Timestamp', 'AdditionalInfo'
    ];

    protected $casts = [
        'AdditionalInfo' => 'json',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'CategoryID');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'SubCategoryID');
    }

    public function item()
    {
        return $this->belongsTo(CategoryItem::class, 'ItemID');
    }
}
