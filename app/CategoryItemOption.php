<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoryItemOption extends Model
{
    protected $fillable = [
        'OptionID', 'ItemID', 'OptionText'
    ];

    public function nestedOptions()
    {
        return $this->hasMany(NestedOption::class, 'ParentOptionID', 'OptionID');
    }
}
