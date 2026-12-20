<?php

namespace App\Payments;

use App\Tenancy\Billing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;

/** Picks the configured gateway and applies verified payments to invoices. */
class PaymentManager
{
    public function enabled(): bool
    {
        return (bool) config('payment.gateway');
    }

    public function driver(?string $name = null): PaymentGateway
    {
        $name = $name ?? config('payment.gateway');

        return match ($name) {
            'sslcommerz' => new SslCommerzGateway(config('payment.sslcommerz')),
            default      => throw new \InvalidArgumentException("Unknown payment gateway [{$name}]"),
        };
    }

    /**
     * Validate a callback and mark the invoice paid when everything matches.
     * Safe to call for the IPN and for the browser return of the same payment.
     */
    public function settle(string $gateway, Request $request): ?Invoice
    {
        $result = $this->driver($gateway)->verify($request);

        if (!$result->successful) {
            Log::warning('Payment not settled', ['gateway' => $gateway, 'reason' => $result->reason, 'tran_id' => $result->reference]);
            return null;
        }

        $invoice = Invoice::where('invoice_number', $result->reference)->first();
        if (!$invoice) {
            Log::warning('Payment for unknown invoice', ['gateway' => $gateway, 'tran_id' => $result->reference]);
            return null;
        }

        if ($invoice->status === 'paid') {
            return $invoice;                                         // duplicate callback
        }

        if (round($result->amount, 2) !== round((float) $invoice->amount, 2) || strtoupper($result->currency) !== strtoupper($invoice->currency)) {
            Log::error('Payment amount mismatch', ['invoice' => $invoice->invoice_number, 'paid' => $result->amount, 'due' => $invoice->amount]);
            return null;
        }

        return Billing::markPaid($invoice, $gateway, $result->transactionId, $result->raw);
    }
}
