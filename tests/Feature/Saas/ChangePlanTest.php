<?php

namespace Tests\Feature\Saas;

use App\Tenancy\Billing;
use Modules\Management\BlogManagement\Blog\Database\Models\Model as Blog;
use Modules\Management\CMSManagement\ComboPrice\Database\Models\Model as ComboPrice;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Tests\TenancyTestCase;

/** Phase 7: changing package never loses data, and the invoice is right. */
class ChangePlanTest extends TenancyTestCase
{
    private $shop;
    private $sub;
    private string $token;

    private function shop(string $slug, string $plan, string $status = 'active', $end = null): void
    {
        $this->shop = $this->makeTenant($slug, $status, $plan);
        $this->sub  = $this->makeSubscription($this->shop, $status, $end ?? now()->addMonth());
        $this->makeOwner($this->shop);
        $this->token = $this->loginToken($this->shop);
    }

    private function api(string $method, string $path, array $data = [])
    {
        return $this->freshAuth()->withToken($this->token)->json($method, $this->shopUrl($this->shop, 'api/v1/saas/billing' . $path), $data);
    }

    private function pay(string $number): void
    {
        Billing::markPaid(Invoice::where('invoice_number', $number)->first(), 'manual', 'TRX-' . $number);
    }

    public function test_upgrade_charges_the_difference_for_the_remaining_days(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(9));
        $this->shop('chg-a', 'basic', 'active', now()->addDays(15));
        $end   = $this->sub->current_period_end->copy();
        $cycle = $end->copy()->subMonth()->diffInDays($end);

        $res = $this->api('POST', '/change-plan', ['plan' => 'medium'])->assertCreated()->assertJsonPath('data.result', 'pay');
        $this->assertEqualsWithDelta((999 - 499) * 15 / $cycle, (float) $res->json('data.amount'), 0.5);
        $this->assertSame('basic', $this->shop->fresh()->plan->slug, 'nothing opens before it is paid');

        $this->pay($res->json('data.invoice_number'));

        $this->assertSame('medium', $this->shop->fresh()->plan->slug);
        $this->assertTrue($this->sub->fresh()->current_period_end->equalTo($end), 'an upgrade never extends the period');
    }

    public function test_a_late_upgrade_payment_does_not_buy_a_cheap_month(): void
    {
        $this->shop('chg-b', 'basic', 'active', now()->addDay());
        $number = $this->api('POST', '/change-plan', ['plan' => 'pro'])->json('data.invoice_number');

        $this->travel(5)->days();
        $end = $this->sub->fresh()->current_period_end;
        $this->pay($number);

        $this->assertTrue($this->sub->fresh()->current_period_end->equalTo($end));
    }

    public function test_downgrade_waits_for_the_period_end_and_can_be_undone(): void
    {
        $this->shop('chg-c', 'pro', 'active', now()->addDays(10));

        $this->api('POST', '/change-plan', ['plan' => 'basic'])->assertOk()->assertJsonPath('data.result', 'scheduled');
        $this->assertSame('pro', $this->shop->fresh()->plan->slug);

        // The renewal already carries the smaller price, and paying it early keeps Professional until the end
        $renewal = Billing::issueInvoice($this->sub->fresh());
        $this->assertEquals(499, $renewal->amount);
        Billing::markPaid($renewal, 'manual', 'TRX-REN');
        $this->assertSame('pro', $this->shop->fresh()->plan->slug);

        $this->artisan('saas:apply-plan-changes')->assertSuccessful();
        $this->assertSame('pro', $this->shop->fresh()->plan->slug);

        $this->travel(11)->days();
        $this->artisan('saas:apply-plan-changes')->assertSuccessful();
        $this->assertSame('basic', $this->shop->fresh()->plan->slug);

        $this->shop('chg-d', 'pro', 'active', now()->addDays(10));
        $this->api('POST', '/change-plan', ['plan' => 'medium'])->assertOk();
        $this->api('POST', '/keep-plan')->assertOk();
        $this->assertNull($this->sub->fresh()->next_plan_id);
    }

    public function test_trial_switches_at_once_without_an_invoice(): void
    {
        $this->shop('chg-e', 'basic', 'trialing', now()->addDays(9));

        $this->api('POST', '/change-plan', ['plan' => 'pro'])->assertOk()->assertJsonPath('data.result', 'now');

        $this->assertSame('pro', $this->shop->fresh()->plan->slug);
        $this->assertSame(0, Invoice::where('tenant_id', $this->shop->id)->count());
    }

    public function test_a_round_trip_keeps_everything_and_fills_only_empty_tables(): void
    {
        $this->shop('chg-f', 'basic', 'trialing', now()->addDays(9));
        [$product, $combo] = tenancy()->runAs($this->shop, fn () => [
            Product::create(['name' => 'My own product', 'regular_price' => 10, 'status' => 'active'])->id,
            ComboPrice::create(['heading' => 'My combo', 'status' => 'active'])->id,
        ]);

        foreach (['medium', 'pro'] as $plan) {
            $this->api('POST', '/change-plan', ['plan' => $plan])->assertOk();
        }
        tenancy()->runAs($this->shop, function () {
            $this->assertSame(['My own product'], Product::pluck('name')->all(), 'no sample products next to real ones');
            $this->assertSame(2, Blog::count(), 'the blog was empty, so it got its starter posts');
        });

        $this->api('POST', '/change-plan', ['plan' => 'basic'])->assertOk();
        tenancy()->runAs($this->shop, function () use ($product, $combo) {
            $this->assertNotNull(Product::find($product));
            $this->assertSame('My combo', ComboPrice::find($combo)->heading);
            $this->assertSame(1, ComboPrice::count());
            $this->assertSame(2, Blog::count(), 'closed modules keep their rows');
        });
    }

    public function test_a_smaller_plan_is_allowed_and_keeps_everything(): void
    {
        $this->shop('chg-g', 'medium', 'trialing', now()->addDays(9));
        tenancy()->runAs($this->shop, fn () => collect(['A', 'B'])->each(fn ($n) => Product::create(['name' => $n, 'status' => 'active'])));

        $res = $this->api('POST', '/change-plan', ['plan' => 'basic'])->assertOk()->assertJsonPath('data.result', 'now');
        $this->assertStringContainsString('প্রোডাক্ট 2টি', $res->json('data.note'));
        $this->assertSame('basic', $this->shop->fresh()->plan->slug);
        tenancy()->runAs($this->shop, fn () => $this->assertSame(2, Product::count(), 'nothing deleted'));

        $this->api('POST', '/change-plan', ['plan' => 'medium'])->assertOk();
        $this->api('POST', '/change-plan', ['plan' => 'medium'])->assertStatus(422)->assertJsonPath('data.code', 'same_plan');
        tenancy()->runAs($this->shop, fn () => $this->assertSame(2, Product::count()));
    }

    public function test_a_custom_domain_closes_with_the_plan_but_its_record_stays(): void
    {
        $this->withoutVite();
        $this->shop('chg-h', 'medium', 'trialing', now()->addDays(9));
        $this->shop->domains()->create(['domain' => 'my-brand.test', 'is_primary' => false, 'verified_at' => now()]);
        $this->get('http://my-brand.test/')->assertOk();
        $this->closeFeature('basic', 'custom_domain');   // a plan without own domain

        $this->api('POST', '/change-plan', ['plan' => 'basic'])->assertOk();
        $this->get('http://my-brand.test/')->assertNotFound();
        $this->get($this->shopUrl($this->shop))->assertOk();
        $this->assertDatabaseHas('tenant_domains', ['domain' => 'my-brand.test']);

        $this->api('POST', '/change-plan', ['plan' => 'medium'])->assertOk();
        $this->get('http://my-brand.test/')->assertOk();
    }
}
