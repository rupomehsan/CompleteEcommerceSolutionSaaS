<?php

namespace App\Payments;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * SSLCommerz hosted checkout (v4 session API + validation server API).
 *   start():  POST {base}/gwprocess/v4/api.php           → GatewayPageURL
 *   verify(): GET  {base}/validator/api/validationserverAPI.php?val_id=… → status VALID|VALIDATED
 */
class SslCommerzGateway implements PaymentGateway
{
    public function __construct(protected array $config)
    {
    }

    public function name(): string
    {
        return 'sslcommerz';
    }

    protected function baseUrl(): string
    {
        return rtrim($this->config['sandbox'] ? $this->config['sandbox_url'] : $this->config['live_url'], '/');
    }

    public function start(Invoice $invoice, Tenant $tenant, array $urls): string
    {
        $response = Http::asForm()->timeout(20)->post($this->baseUrl() . '/gwprocess/v4/api.php', [
            'store_id'         => $this->config['store_id'],
            'store_passwd'     => $this->config['store_password'],
            'total_amount'     => number_format((float) $invoice->amount, 2, '.', ''),
            'currency'         => $invoice->currency ?: 'BDT',
            'tran_id'          => $invoice->invoice_number,
            'success_url'      => $urls['success'],
            'fail_url'         => $urls['fail'],
            'cancel_url'       => $urls['cancel'],
            'ipn_url'          => $urls['ipn'],
            'cus_name'         => $tenant->name,
            'cus_email'        => $tenant->owner_email ?: 'billing@' . config('tenancy.base_domain'),
            'cus_phone'        => $tenant->owner_phone ?: '01700000000',
            'cus_add1'         => 'Bangladesh',
            'cus_city'         => 'Dhaka',
            'cus_country'      => 'Bangladesh',
            'shipping_method'  => 'NO',
            'product_name'     => 'Subscription ' . $invoice->invoice_number,
            'product_category' => 'SaaS',
            'product_profile'  => 'non-physical-goods',
            'value_a'          => (string) $tenant->id,
        ]);

        $data = $response->json() ?? [];

        if (!$response->ok() || ($data['status'] ?? '') !== 'SUCCESS' || empty($data['GatewayPageURL'])) {
            throw new \RuntimeException('SSLCommerz session failed: ' . ($data['failedreason'] ?? $response->status()));
        }

        return $data['GatewayPageURL'];
    }

    public function verify(Request $request): PaymentResult
    {
        $valId = (string) $request->input('val_id');
        $tranId = $request->input('tran_id');

        if ($valId === '') {
            return PaymentResult::failed('No val_id (status: ' . $request->input('status', 'unknown') . ')', $request->all(), $tranId);
        }

        $response = Http::timeout(20)->get($this->baseUrl() . '/validator/api/validationserverAPI.php', [
            'val_id'       => $valId,
            'store_id'     => $this->config['store_id'],
            'store_passwd' => $this->config['store_password'],
            'v'            => 1,
            'format'       => 'json',
        ]);

        $data = $response->json() ?? [];

        if (!$response->ok() || !in_array($data['status'] ?? '', ['VALID', 'VALIDATED'], true)) {
            return PaymentResult::failed('Validation status: ' . ($data['status'] ?? $response->status()), $data, $tranId);
        }

        return new PaymentResult(
            true,
            $data['tran_id'] ?? null,
            (float) ($data['currency_amount'] ?? $data['amount'] ?? 0),
            (string) ($data['currency_type'] ?? $data['currency'] ?? 'BDT'),
            $data['bank_tran_id'] ?? $data['val_id'] ?? $valId,
            $data
        );
    }
}
