<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Encore\Admin\Auth\Database\Administrator;


class Branch extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'branches';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'address', 'zone_id', 'admin_id', 'created_at', 'updated_at'];

    /**
     * Get the zone that the branch belongs to.
     */
    public function zone()
    {
        return $this->belongsTo('App\Models\Zone', 'zone_id');
    }

        /**
     * Get the staff for the branch.
     */
    public function staff()
    {
        return $this->hasMany('App\Staff', 'branch_id');
    }

    /**
     * Get the admin for the branch.
     */
    public function admin()
    {
        return $this->belongsTo('Encore\Admin\Auth\Database\Administrator', 'admin_id');
    }
    
}
