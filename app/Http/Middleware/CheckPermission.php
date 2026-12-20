<?php

namespace App\Http\Middleware;

use App\Support\CurrentPackage;
use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    /**
     * Supports single slug: permission:role-view
     * Supports OR logic:    permission:role-details|role-edit
     */
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        if (!auth('api')->check()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        /** @var \Modules\Management\UserManagement\User\Database\Models\Model $user */
        $user = auth('api')->user();

        // SaaS (defense-in-depth): the token's user must belong to the shop this
        // request is for. The tenant scope on the user model already makes a
        // foreign token resolve to "no user"; this guards against any bypass.
        if (!tenancy()->check() || (int) $user->tenant_id !== (int) tenancy()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $slugs = explode('|', $permission);

        // Package next: not even the super admin can use a module outside the current package
        if (!CurrentPackage::allowsAny($slugs)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'This feature is not included in your package.',
                'code'    => 'package_locked',
                'package' => CurrentPackage::key(),
            ], 403);
        }

        $role = $user->role()->with('permissions')->first();

        // serial_no 1 = this shop's owner. Roles are per shop, so this grants
        // nothing in any other shop or on the platform.
        if ($role && $role->serial_no == 1) {
            return $next($request);
        }

        if (!$role || !$role->hasAnyPermission($slugs)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to perform this action.'
            ], 403);
        }

        return $next($request);
    }
}
