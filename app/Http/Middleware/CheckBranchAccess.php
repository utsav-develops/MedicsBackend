<?php

namespace App\Http\Middleware;

use Closure;
use Encore\Admin\Facades\Admin;
use Illuminate\Support\Facades\Auth;

class CheckBranchAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $admin = Admin::user();
        $staffBranchId = $request->route('staff')->branch_id ?? null;

        if ($admin && $admin->branch_id && $staffBranchId && $admin->branch_id != $staffBranchId) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
