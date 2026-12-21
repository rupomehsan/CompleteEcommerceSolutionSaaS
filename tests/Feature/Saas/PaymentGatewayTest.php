<?php

namespace Tests\Feature\Saas;

use App\Tenancy\Billing;
use Illuminate\Support\Facades\Http;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Tests\TenancyTestCase;

/** F7.3 — SSLCommerz checkout, IPN and browser return (HTTP faked). */
class PaymentGatewayTest extends TenancyTestCase
{
    private const SANDBOX = 'https://sandbox.sslcommerz.com';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'payment.gateway' => 'sslcommerz',
            'payment.sslcommerz.store_id' => 'test-store',
            'payment.sslcommerz.store_password' => 'test-pass',
            'payment.sslcommerz.sandbox' => true,
        ]);
    }

    /** A suspended shop with an open ৳999 invoice. */
    private function shopWithInvoice(string $slug): array
    {
        $shop = $this->makeTenant($slug, 'suspended', 'medium');
        $sub  = $this->makeSubscription($shop, 'suspended', now()->subDays(10));
        $this->makeOwner($shop);

        return [$shop, Billing::issueInvoice($sub)];
    }

    private function fakeValidation(string $status, Invoice $invoice, ?float $amount = null): void
    {
        Http::fake([
            self::SANDBOX . '/validator/*' => Http::response([
                'status' => $status, 'tran_id' => $invoice->invoice_number, 'val_id' => 'VAL-1',
                'amount' => $amount ?? (float) $invoice->amount, 'currency' => 'BDT', 'bank_tran_id' => 'BANK-' . $invoice->id,
            ]),
        ]);
    }

    public function test_checkout_session_returns_the_gateway_page(): void
    {
        [$shop, $invoice] = $this->shopWithInvoice('pg-a');
        Http::fake([self::SANDBOX . '/gwprocess/v4/api.php' => Http::response(['status' => 'SUCCESS', 'GatewayPageURL' => 'https://sandbox.sslcommerz.com/pay/abc'])]);

        $this->freshAuth()->withToken($this->loginToken($shop))
            ->postJson($this->shopUrl($shop, "api/v1/saas/billing/invoices/{$invoice->invoice_number}/pay-online"))
            ->assertOk()->assertJsonPath('data.url', 'https://sandbox.sslcommerz.com/pay/abc');

        Http::assertSent(fn ($r) => str_contains($r->url(), 'gwprocess') && $r['tran_id'] === $invoice->invoice_number
            && $r['total_amount'] === '999.00' && str_contains($r['ipn_url'], 'localhost/api/billing/ipn/sslcommerz')
            && str_contains($r['success_url'], 'pg-a.localhost/saas/payment-return/sslcommerz/success'));
    }

    public function test_valid_ipn_pays_the_invoice_once(): void
    {
        [$shop, $invoice] = $this->shopWithInvoice('pg-b');
        $this->fakeValidation('VALID', $invoice);
        $ipn = fn () => $this->post($this->centralUrl('api/billing/ipn/sslcommerz'), ['tran_id' => $invoice->invoice_number, 'val_id' => 'VAL-1', 'status' => 'VALID']);

        $ipn()->assertOk()->assertSee('OK');
        $end = $invoice->subscription->fresh()->current_period_end;
        $ipn()->assertOk();                                                        // duplicate IPN

        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame('sslcommerz', $invoice->fresh()->gateway);
        $this->assertEquals($end, $invoice->subscription->fresh()->current_period_end, 'extended only once');
        $this->assertSame('active', $shop->fresh()->status);
    }

    public function test_wrong_amount_or_invalid_validation_does_not_pay(): void
    {
        [, $invoice] = $this->shopWithInvoice('pg-c');

        $this->fakeValidation('VALID', $invoice, 1.00);
        $this->post($this->centralUrl('api/billing/ipn/sslcommerz'), ['tran_id' => $invoice->invoice_number, 'val_id' => 'VAL-1'])->assertSee('IGNORED');
        $this->assertSame('unpaid', $invoice->fresh()->status);

        $this->fakeValidation('INVALID_TRANSACTION', $invoice);
        $this->post($this->centralUrl('api/billing/ipn/sslcommerz'), ['tran_id' => $invoice->invoice_number, 'val_id' => 'FAKE', 'status' => 'VALID'])->assertSee('IGNORED');
        $this->assertSame('unpaid', $invoice->fresh()->status);

        // no val_id at all (e.g. a forged "status=VALID" post)
        $this->post($this->centralUrl('api/billing/ipn/sslcommerz'), ['tran_id' => $invoice->invoice_number, 'status' => 'VALID'])->assertSee('IGNORED');
        $this->assertSame('unpaid', $invoice->fresh()->status);
    }

    public function test_ipn_only_on_the_central_domain(): void
    {
        $shop = $this->makeTenant('pg-d');                              // active shop: reaches the route
        $this->post($this->shopUrl($shop, 'api/billing/ipn/sslcommerz'), ['val_id' => 'x'])->assertNotFound();
        $this->post($this->centralUrl('api/billing/ipn/unknown'), ['val_id' => 'x'])->assertNotFound();
    }

    public function test_browser_return_settles_and_goes_back_to_billing(): void
    {
        [$shop, $invoice] = $this->shopWithInvoice('pg-e');
        $this->fakeValidation('VALIDATED', $invoice);

        // the gateway POSTs a form (no CSRF token) to the shop's return URL
        $this->post($this->shopUrl($shop, 'saas/payment-return/sslcommerz/success'), ['tran_id' => $invoice->invoice_number, 'val_id' => 'VAL-1'])
            ->assertRedirect('/admin#/billing?payment=success');
        $this->assertSame('paid', $invoice->fresh()->status);

        $this->post($this->shopUrl($shop, 'saas/payment-return/sslcommerz/cancel'))->assertRedirect('/admin#/billing?payment=cancelled');
    }

    public function test_online_payment_disabled_without_gateway(): void
    {
        config(['payment.gateway' => null]);
        [$shop, $invoice] = $this->shopWithInvoice('pg-f');

        $this->freshAuth()->withToken($this->loginToken($shop))
            ->postJson($this->shopUrl($shop, "api/v1/saas/billing/invoices/{$invoice->invoice_number}/pay-online"))->assertStatus(422);
    }
}
