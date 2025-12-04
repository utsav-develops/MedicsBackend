<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryItemOption extends Model
{
    protected $connection = 'mysql_secondary';
    protected $table = 'CategoryItemOptions';
    protected $primaryKey = 'OptionID';
    public $timestamps = false;

    protected $fillable = [
        'ItemID',
        'OptionText'
    ];

    public function categoryItem()
    {
        return $this->belongsTo(CategoryItem::class, 'ItemID');
    }
}
