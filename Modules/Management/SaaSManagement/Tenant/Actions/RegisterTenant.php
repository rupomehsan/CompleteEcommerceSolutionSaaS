<?php

namespace Modules\Management\SaaSManagement\Tenant\Actions;

use App\Jobs\ProvisionTenantContent;
use App\Tenancy\Billing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\UserManagement\Role\Database\Models\Model as Role;
use Modules\Management\UserManagement\Role\Database\Models\Permission;
use Modules\Management\UserManagement\User\Database\Models\Model as User;

/**
 * Creates a new shop, from the signup form or by the platform owner:
 * tenant + domain + default roles + owner + trial subscription, all in one
 * transaction, then queues the default content (ProvisionTenantContent).
 */
class RegisterTenant
{
    public const SLUG_PATTERN = '/^[a-z0-9](?:[a-z0-9-]{1,38}[a-z0-9])$/';

    /** Why a slug cannot be used, or null when it is free. */
    public static function slugProblem(?string $slug): ?string
    {
        $slug = strtolower(trim((string) $slug));

        if (!preg_match(self::SLUG_PATTERN, $slug) || str_contains($slug, '--')) {
            return 'শুধু ইংরেজি ছোট হাতের অক্ষর, সংখ্যা ও হাইফেন (৩–৪০ অক্ষর) ব্যবহার করুন।';
        }

        if (in_array($slug, config('tenancy.reserved_slugs', []), true)) {
            return 'এই নামটি সংরক্ষিত, অন্য নাম দিন।';
        }

        if (Tenant::withTrashed()->where('slug', $slug)->exists()) {
            return 'এই নামে আগে থেকেই একটি শপ আছে।';
        }

        return null;
    }

    /**
     * `paid` (platform owner only): the first period is already paid for, so no trial.
     *
     * @param array{shop_name:string, slug:string, owner_name:string, email:string, phone:string, password:string, plan:string, billing_cycle?:string, paid?:bool} $data
     * @return array{tenant: Tenant, owner: User}
     */
    public static function execute(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $plan  = Plan::active()->where('slug', $data['plan'])->firstOrFail();
            $cycle = ($data['billing_cycle'] ?? 'monthly') === 'yearly' ? 'yearly' : 'monthly';
            $paid  = (bool) ($data['paid'] ?? false);

            $tenant = Tenant::create([
                'name'          => $data['shop_name'],
                'slug'          => strtolower(trim($data['slug'])),
                'plan_id'       => $plan->id,
                'status'        => 'pending',                       // becomes "trialing" once content is provisioned
                'trial_ends_at' => $paid ? null : now()->addDays($plan->trial_days ?: config('tenancy.trial_days')),
                'owner_email'   => $data['email'],
                'owner_phone'   => $data['phone'],
                'meta'          => ['onboarding_step' => 'shop', 'onboarding_completed' => false],
            ]);

            $tenant->domains()->create([
                'domain'      => $tenant->slug . '.' . config('tenancy.base_domain'),
                'is_primary'  => true,
                'verified_at' => now(),
            ]);

            // Roles and the owner are created inside the shop (tenant_id is filled in)
            $owner = tenancy()->runAs($tenant, function () use ($data) {
                $ownerRole = Role::create(['name' => 'Owner', 'serial_no' => 1]);
                $manager   = Role::create(['name' => 'Manager', 'serial_no' => 2]);
                Role::create(['name' => 'Staff', 'serial_no' => 3]);

                // Managers get everything except user / role administration
                $manager->permissions()->sync(
                    Permission::where('status', 'active')
                        ->whereNotIn('category', ['User Management', 'Role Management', 'Billing'])
                        ->pluck('id')
                );

                return User::create([
                    'role_id'  => $ownerRole->id,
                    'name'     => mb_substr($data['owner_name'], 0, 30),
                    'email'    => $data['email'],
                    'password' => Hash::make($data['password']),
                    'status'   => 'active',
                ]);
            });

            $tenant->update(['owner_user_id' => $owner->id]);

            Subscription::create([
                'tenant_id'            => $tenant->id,
                'plan_id'              => $plan->id,
                'billing_cycle'        => $cycle,
                'status'               => $paid ? 'active' : 'trialing',
                'current_period_start' => now(),
                'current_period_end'   => $paid ? Billing::addCycle(now(), $cycle) : $tenant->trial_ends_at,
            ]);

            // Only the id travels through the queue (never the password)
            ProvisionTenantContent::dispatch($tenant->id)->afterCommit();

            return ['tenant' => $tenant, 'owner' => $owner];
        });
    }
}
