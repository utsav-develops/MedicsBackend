<?php

namespace App\Admin;

use Encore\Admin\Auth\Database\Role;

class RoleHelper
{
    public static function getRoleIdByName($roleName)
    {
        return Role::where('name', $roleName)->value('id');
    }
}
