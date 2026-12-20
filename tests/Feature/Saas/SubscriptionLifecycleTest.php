<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\Mail;
use Modules\Mail\SaasNoticeMail;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Tests\TenancyTestCase;

/** F5.3 — the nightly billing commands move shops through their lifecycle. */
class SubscriptionLifecycleTest extends TenancyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    public function test_trial_reminders_are_sent_once(): void
    {
        $shop = $this->makeTenant('life-a', 'trialing');
        $shop->update(['owner_email' => 'owner@life.test']);
        $this->makeSubscription($shop, 'trialing', now()->addDays(3)->setTime(15, 0));

        $this->artisan('saas:send-trial-reminders')->assertSuccessful();
        $this->artisan('saas:send-trial-reminders')->assertSuccessful();

        Mail::assertSent(SaasNoticeMail::class, 1);
    }

    public function test_renewal_invoice_is_created_once(): void
    {
        $shop = $this->makeTenant('life-b');
        $this->makeSubscription($shop, 'active', now()->addDays(2));

        $this->artisan('saas:generate-renewal-invoices')->assertSuccessful();
        $this->artisan('saas:generate-renewal-invoices')->assertSuccessful();

        $this->assertSame(1, Invoice::where('tenant_id', $shop->id)->where('status', 'unpaid')->count());
    }

    public function test_unpaid_period_goes_past_due_then_suspended_after_grace(): void
    {
        $this->withoutVite();
        $shop = $this->makeTenant('life-c');
        $sub  = $this->makeSubscription($shop, 'active', now()->subDay());

        $this->artisan('saas:mark-past-due')->assertSuccessful();
        $this->assertSame('past_due', $sub->fresh()->status);
        $this->assertSame('past_due', $shop->fresh()->status);
        $this->get($this->shopUrl($shop, '/'))->assertOk();            // storefront stays open during grace

        $this->travel(config('tenancy.grace_days') + 1)->days();
        $this->artisan('saas:suspend-overdue')->assertSuccessful();
        $this->assertSame('suspended', $shop->fresh()->status);
        $this->get($this->shopUrl($shop, '/'))->assertStatus(402);
    }

    public function test_expired_trial_is_suspended(): void
    {
        $shop = $this->makeTenant('life-d', 'trialing');
        $sub  = $this->makeSubscription($shop, 'trialing', now()->subHour());

        $this->artisan('saas:suspend-overdue')->assertSuccessful();
        $this->assertSame('suspended', $sub->fresh()->status);
        $this->assertNotNull($shop->fresh()->suspended_at);
    }

    public function test_requested_cancellation_takes_effect_at_period_end(): void
    {
        $shop = $this->makeTenant('life-e');
        $sub  = $this->makeSubscription($shop, 'active', now()->subMinute());
        $sub->update(['cancel_at' => now()->subMinute()]);

        $this->artisan('saas:mark-past-due')->assertSuccessful();
        $this->assertSame('cancelled', $shop->fresh()->status);
        $this->assertNotEmpty($shop->fresh()->meta['cancelled_at']);
    }

    public function test_purge_is_a_dry_run_unless_forced(): void
    {
        $gone = $this->makeTenant('life-f', 'cancelled');
        $gone->update(['meta' => ['cancelled_at' => now()->subDays(91)->toIso8601String()]]);
        $sub = $this->makeSubscription($gone, 'cancelled', now()->subDays(100));
        \App\Tenancy\Billing::issueInvoice($sub)->update(['status' => 'paid']);
        $keep = $this->makeTenant('life-g');
        foreach ([$gone, $keep] as $t) {
            tenancy()->runAs($t, fn () => Product::create(['name' => 'P', 'status' => 'active']));
        }

        $this->artisan('saas:purge-cancelled')->assertSuccessful();
        $this->assertSame(1, tenancy()->runAs($gone, fn () => Product::count()), 'dry run deletes nothing');

        $this->artisan('saas:purge-cancelled', ['--force' => true])->assertSuccessful();
        $this->assertSame(0, \DB::table('products')->where('tenant_id', $gone->id)->count());
        $this->assertSame(1, tenancy()->runAs($keep, fn () => Product::count()), 'other shops untouched');
        $this->assertSame(1, Invoice::where('tenant_id', $gone->id)->count(), 'billing records are kept');
        $this->assertTrue(Tenant::onlyTrashed()->whereKey($gone->id)->exists(), 'tenant soft-deleted, slug stays reserved');
    }
}
