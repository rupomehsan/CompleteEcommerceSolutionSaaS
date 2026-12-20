<?php

namespace App\Tenancy;

use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Holds "which shop is this request for". Registered as a singleton.
 *
 * - tenant set      → every BelongsToTenant query is filtered to that shop
 * - central mode    → platform admin context, no filter (sees every shop)
 * - neither         → fail-closed: tenant-scoped queries return nothing
 */
class TenantManager
{
    protected ?Tenant $tenant = null;

    protected bool $central = false;

    public function set(?Tenant $tenant): void
    {
        $this->tenant  = $tenant;
        $this->central = false;
    }

    public function get(): ?Tenant
    {
        return $this->tenant;
    }

    public function id(): ?int
    {
        return $this->tenant?->id;
    }

    public function check(): bool
    {
        return $this->tenant !== null;
    }

    public function isCentral(): bool
    {
        return $this->central;
    }

    /** Platform-admin context: tenant scopes are lifted. */
    public function enterCentral(): void
    {
        $this->tenant  = null;
        $this->central = true;
    }

    public function forgetCurrent(): void
    {
        $this->tenant  = null;
        $this->central = false;
    }

    /**
     * Run code inside one shop's context (seeders, jobs, commands, tests).
     * The previous context is always restored, even when the callback throws.
     */
    public function runAs(Tenant $tenant, callable $callback): mixed
    {
        [$previousTenant, $previousCentral] = [$this->tenant, $this->central];

        $this->set($tenant);

        try {
            return $callback($tenant);
        } finally {
            $this->tenant  = $previousTenant;
            $this->central = $previousCentral;
        }
    }

    /** Run code in central (all shops) context, restoring the previous one afterwards. */
    public function runCentral(callable $callback): mixed
    {
        [$previousTenant, $previousCentral] = [$this->tenant, $this->central];

        $this->enterCentral();

        try {
            return $callback();
        } finally {
            $this->tenant  = $previousTenant;
            $this->central = $previousCentral;
        }
    }

    /** @var array<int, array{0: ?Tenant, 1: bool}> contexts saved while queued jobs run */
    protected array $stack = [];

    /** Enter a context, remembering the current one (used around queued jobs). */
    public function push(?Tenant $tenant, bool $central = false): void
    {
        $this->stack[] = [$this->tenant, $this->central];
        $this->tenant  = $tenant;
        $this->central = $central && $tenant === null;
    }

    /** Return to the context saved by the matching push(). */
    public function pop(): void
    {
        [$this->tenant, $this->central] = array_pop($this->stack) ?? [null, false];
    }
}
