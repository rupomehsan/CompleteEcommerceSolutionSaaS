<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Tenant::factory()->create(['slug' => 'shop-a'])  → an active shop with its
 * {slug}.{base_domain} domain (verified).
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        $slug = 'shop-' . Str::lower(Str::random(8));

        return [
            'name'        => ucfirst($slug),
            'slug'        => $slug,
            'status'      => 'active',
            'plan_id'     => Plan::where('slug', 'pro')->value('id'),
            'owner_email' => $slug . '@example.test',
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Tenant $tenant) {
            $tenant->domains()->firstOrCreate(
                ['domain' => $tenant->slug . '.' . config('tenancy.base_domain')],
                ['is_primary' => true, 'verified_at' => now()]
            );
        });
    }

    public function status(string $status): static
    {
        return $this->state(['status' => $status]);
    }

    public function plan(string $slug): static
    {
        return $this->state(['plan_id' => Plan::where('slug', $slug)->value('id')]);
    }
}
