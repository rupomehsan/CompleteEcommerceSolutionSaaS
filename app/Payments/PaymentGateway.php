<?php

namespace App\Payments;

use Illuminate\Http\Request;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

interface PaymentGateway
{
    public function name(): string;

    /** Start a hosted payment; returns the URL to send the merchant to. */
    public function start(Invoice $invoice, Tenant $tenant, array $urls): string;

    /**
     * Validate a callback (IPN or browser return) with the gateway's own API.
     * Never trust the posted fields alone.
     */
    public function verify(Request $request): PaymentResult;
}
