<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$roles
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    {
        $user = Auth::guard('admin')->user(); // Use the 'admin' guard for laravel-admin

        if (!$user) {
            abort(403, 'Unauthorized access - No user found');
        }

        // Log the roles being checked
        Log::info('Roles being checked: ' . implode(', ', $roles));

        // Get role IDs based on the provided slugs
        $roleIds = DB::table('admin_roles')
            ->whereIn('slug', $roles)
            ->pluck('id')
            ->toArray();

        // Debug: Output role IDs
        Log::info('Role IDs: ' . implode(', ', $roleIds));

        // Get the roles of the current user
        $userRoleIds = DB::table('admin_role_users')
            ->where('user_id', $user->id)
            ->pluck('role_id')
            ->toArray();

        // Debug: Output user's role IDs
        Log::info('User Role IDs: ' . implode(', ', $userRoleIds));

        // Check if the user has any of the specified role IDs
        if (!array_intersect($roleIds, $userRoleIds)) {
            Log::info('No intersection found between role IDs and user role IDs.');
            abort(403, 'Unauthorized access - Role mismatch');
        }

        // Check if the user is assigned to a branch and has the correct role
        $userBranchId = DB::table('branches')
            ->where('admin_id', $user->id)
            ->pluck('id')
            ->first();

        // Debug: Output user's branch ID
        Log::info('User Branch ID: ' . $userBranchId);

        // If the user has no branch assigned, deny access
        if (is_null($userBranchId)) {
            abort(403, 'Unauthorized access - No branch assigned');
        }

        // Allow access if the checks pass
        return $next($request);
    }
}
