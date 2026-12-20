<?php

namespace App\Console\Commands\Saas;

use App\Http\Middleware\IdentifyTenant;
use App\Tenancy\TenantData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Turns the data of the pre-SaaS single shop into one tenant:
 *   - creates the tenant (+ its sub-domain and the old domain, verified)
 *   - assigns every row with tenant_id = NULL to it
 *   - links the owner (role serial_no 1) and opens an active subscription
 *
 * Run after the migrations (which add tenant_id). Safe to run again.
 */
class AdoptExistingShop extends SaasCommand
{
    protected $signature = 'saas:adopt-existing-shop
        {--slug= : Sub-domain for the shop, e.g. "myshop" (myshop.BASE_DOMAIN)}
        {--name= : Shop name (default: the site_name setting)}
        {--domain=* : The shop\'s current domain(s), e.g. --domain=myshop.com --domain=www.myshop.com}
        {--plan=pro : Plan slug}
        {--months=12 : Months the subscription runs before the first invoice}
        {--dry-run : Only show what would change}';

    protected $description = 'Assign the existing single-shop data to a tenant (pre-SaaS → SaaS upgrade)';

    public function handle(): int
    {
        $slug = strtolower(trim((string) $this->option('slug')));
        if (!preg_match('/^[a-z0-9](?:[a-z0-9-]{1,38}[a-z0-9])$/', $slug)) {
            $this->error('Give a valid --slug (3–40 chars: a-z, 0-9, hyphen).');
            return self::FAILURE;
        }

        $plan = Plan::where('slug', $this->option('plan'))->first();
        if (!$plan) {
            $this->error("Plan [{$this->option('plan')}] not found. Seed plans first (config tenancy.global_seeders).");
            return self::FAILURE;
        }

        $tables = TenantData::tables();
        $orphans = collect($tables)->mapWithKeys(fn ($t) => [$t => DB::table($t)->whereNull('tenant_id')->count()])->filter();

        $existing = Tenant::withTrashed()->where('slug', $slug)->first();
        $this->table(['table', 'rows without shop'], $orphans->map(fn ($n, $t) => [$t, $n])->values());
        $this->line(($existing ? "Shop [{$slug}] exists (id {$existing->id})" : "Shop [{$slug}] will be created")
            . ', ' . $orphans->sum() . ' rows will be assigned to it.');

        if ($this->option('dry-run')) {
            return self::SUCCESS;
        }

        $tenant = DB::transaction(function () use ($slug, $plan, $tables, $existing) {
            $name = $this->option('name') ?: $this->legacySetting('site_name') ?: ucfirst($slug);

            $tenant = $existing ?? Tenant::create([
                'name'    => $name,
                'slug'    => $slug,
                'plan_id' => $plan->id,
                'status'  => 'active',
                'meta'    => ['onboarding_step' => 'finish', 'onboarding_completed' => true, 'adopted_at' => now()->toIso8601String()],
            ]);

            // 1) data
            foreach ($tables as $table) {
                DB::table($table)->whereNull('tenant_id')->update(['tenant_id' => $tenant->id]);
            }

            // 2) domains: platform sub-domain + the current domain(s), already verified
            $tenant->domains()->firstOrCreate(
                ['domain' => $slug . '.' . config('tenancy.base_domain')],
                ['is_primary' => false, 'verified_at' => now()]
            );
            $custom = collect($this->option('domain'))->map(fn ($d) => strtolower(trim($d)))->filter()->values();
            foreach ($custom as $i => $domain) {
                $tenant->domains()->updateOrCreate(['domain' => $domain], ['verified_at' => now(), 'is_primary' => false]);
            }
            $primary = $custom->first() ?? $slug . '.' . config('tenancy.base_domain');
            $tenant->domains()->update(['is_primary' => false]);
            $tenant->domains()->where('domain', $primary)->update(['is_primary' => true]);

            // 3) owner = first user with the top role of this shop
            $owner = DB::table('users')->join('roles', 'roles.id', '=', 'users.role_id')
                ->where('users.tenant_id', $tenant->id)->where('roles.serial_no', 1)
                ->orderBy('users.id')->select('users.id', 'users.email')->first();
            $tenant->update([
                'owner_user_id' => $tenant->owner_user_id ?: $owner?->id,
                'owner_email'   => $tenant->owner_email ?: $owner?->email,
                'owner_phone'   => $tenant->owner_phone ?: $this->legacySetting('phone_number', $tenant->id),
            ]);

            // 4) subscription
            if (!Subscription::where('tenant_id', $tenant->id)->exists()) {
                Subscription::create([
                    'tenant_id'            => $tenant->id,
                    'plan_id'              => $plan->id,
                    'billing_cycle'        => 'monthly',
                    'status'               => 'active',
                    'current_period_start' => now(),
                    'current_period_end'   => now()->addMonths((int) $this->option('months')),
                ]);
            }

            return $tenant;
        });

        foreach ($tenant->domains()->pluck('domain') as $domain) {
            IdentifyTenant::forgetHost($domain);
        }
        Cache::forget('t' . $tenant->id . ':homepage-cms');
        AuditLogModel::record(null, 'tenant.adopted', $tenant->id, ['slug' => $slug, 'rows' => $orphans->sum()]);

        $this->info("Done: shop [{$tenant->slug}] id {$tenant->id}, primary domain {$tenant->fresh()->primaryDomain()}.");

        return self::SUCCESS;
    }

    /** Read a website setting directly (works before and after adoption). */
    private function legacySetting(string $key, ?int $tenantId = null): ?string
    {
        $query = DB::table('con_setting_title')->where('title', $key);
        $tenantId ? $query->where('tenant_id', $tenantId) : $query->whereNull('tenant_id');
        $titleId = $query->value('id');

        return $titleId ? DB::table('con_setting_title_values')->where('setting_title_id', $titleId)->value('value') : null;
    }
}
