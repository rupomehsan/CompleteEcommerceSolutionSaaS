<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Modules\Management\UserManagement\Role\Database\Models\Model as Role;

/**
 * Shoppers who sign up on a shop's storefront are rows of the normal `users` table whose role is
 * "Customer" (roles.serial_no = 9999, one per shop, no permissions). The admin side never sees them:
 * see App\Scopes\ExcludeCustomers.
 */
final class CustomerRole
{
    public const SERIAL = 9999;

    /** The shop's customer role ids (a query, so it can sit inside a sub-select) */
    public static function ids(): Builder
    {
        return Role::withoutGlobalScope(HideCustomerRole::NAME)->where('serial_no', self::SERIAL)->select('id');
    }

    /** The current shop's customer role, made on first use */
    public static function id(): int
    {
        $role = Role::withoutGlobalScope(HideCustomerRole::NAME)->where('serial_no', self::SERIAL)->first()
            ?? Role::create(['name' => 'Customer', 'serial_no' => self::SERIAL, 'status' => 'active']);

        return (int) $role->id;
    }
}
