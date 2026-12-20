<?php

namespace Modules\Management\SaaSManagement\Subscription\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Payments\PaymentManager;
use Illuminate\Http\Request;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;

/**
 * Online subscription payments.
 *   POST /api/v1/saas/billing/invoices/{no}/pay-online   (shop, owner)   → {url}
 *   GET|POST /saas/payment-return/{gateway}/{result}       (shop, browser) → back to billing page
 *   POST /api/billing/ipn/{gateway}                        (central, gateway server-to-server)
 */
class PaymentController extends BaseController
{
    public const RESULTS = ['success', 'fail', 'cancel'];

    public function __construct(protected PaymentManager $payments)
    {
    }

    public function payOnline(string $number)
    {
        if (!$this->payments->enabled()) {
            return messageResponse('অনলাইন পেমেন্ট এখনো চালু হয়নি। bKash/Nagad TrxID দিয়ে পেমেন্ট করুন।', [], 422, 'error');
        }

        $invoice = Invoice::where('tenant_id', tenancy()->id())->where('invoice_number', $number)->where('status', 'unpaid')->first();
        if (!$invoice) {
            return messageResponse('এই ইনভয়েসে পেমেন্ট দেওয়া যাবে না।', [], 404, 'error');
        }

        $gateway = $this->payments->driver();
        $tenant  = tenant();

        try {
            $url = $gateway->start($invoice, $tenant, [
                'success' => tenant_url($tenant, "/saas/payment-return/{$gateway->name()}/success"),
                'fail'    => tenant_url($tenant, "/saas/payment-return/{$gateway->name()}/fail"),
                'cancel'  => tenant_url($tenant, "/saas/payment-return/{$gateway->name()}/cancel"),
                'ipn'     => central_url("/api/billing/ipn/{$gateway->name()}"),
            ]);
        } catch (\Throwable $e) {
            report($e);
            return messageResponse('পেমেন্ট গেটওয়েতে সংযোগ করা যায়নি। কিছুক্ষণ পরে আবার চেষ্টা করুন।', [], 502, 'error');
        }

        return messageResponse('পেমেন্ট পেজে নিয়ে যাওয়া হচ্ছে', ['url' => $url]);
    }

    /** The merchant's browser comes back here (the gateway POSTs a form). */
    public function browserReturn(Request $request, string $gateway, string $result)
    {
        if (!tenancy()->check() || !in_array($result, self::RESULTS, true)) {
            abort(404);
        }

        $status = 'failed';
        if ($result === 'success') {
            // Settle here too: the IPN may arrive later (or not at all on localhost)
            $invoice = $this->payments->settle($gateway, $request);
            $status  = $invoice && (int) $invoice->tenant_id === (int) tenancy()->id() ? 'success' : 'pending';
        } elseif ($result === 'cancel') {
            $status = 'cancelled';
        }

        return redirect('/admin#/billing?payment=' . $status);
    }

    /** Server-to-server notification from the gateway. Always answers 200. */
    public function ipn(Request $request, string $gateway)
    {
        try {
            $invoice = $this->payments->settle($gateway, $request);
        } catch (\InvalidArgumentException) {
            abort(404);
        }

        return response($invoice ? 'OK' : 'IGNORED', 200);
    }
}
