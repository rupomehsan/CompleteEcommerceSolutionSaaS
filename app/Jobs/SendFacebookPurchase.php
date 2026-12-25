<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Management\MarketingManagement\Marketing\Database\Models\Config;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;

/**
 * Server-side Purchase event (Facebook Conversions API).
 * event_id = order_number, the same id the browser pixel sends, so Facebook de-duplicates.
 * Runs in the shop it was dispatched from (tenant-aware queue).
 */
class SendFacebookPurchase implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 3;

    public function __construct(public int $orderId)
    {
    }

    public function handle(): void
    {
        $cfg = Config::current();
        $pixel = ($cfg->data['facebook_pixel_id'] ?? null) ?: get_website_setting('facebook_pixel_id');
        $token = $cfg->secretValues()['fb_capi_token'] ?? null;
        $order = Order::find($this->orderId);
        if (!$pixel || !$token || !$order) {
            return;
        }

        $norm = fn ($v) => hash('sha256', strtolower(trim((string) $v)));
        $phone = preg_replace('/\D+/', '', (string) $order->customer_phone);
        $user = array_filter([
            'ph' => $phone ? [$norm($phone)] : null,
            'em' => $order->customer_email ? [$norm($order->customer_email)] : null,
            'fn' => $order->customer_name ? [$norm(explode(' ', trim($order->customer_name))[0])] : null,
            'client_ip_address' => $order->ip_address,
            'client_user_agent' => $order->user_agent,
            'fbp' => $order->fbp, 'fbc' => $order->fbc,
        ]);

        $event = [
            'event_name' => 'Purchase', 'event_time' => $order->created_at->timestamp,
            'event_id' => $order->order_number, 'action_source' => 'website',
            'event_source_url' => $order->landing_page ?: null,
            'user_data' => $user,
            'custom_data' => ['currency' => get_website_setting('currency_code', 'BDT'), 'value' => (float) $order->total_amount],
        ];
        $payload = ['data' => [array_filter($event)]];
        if ($test = $cfg->secretValues()['fb_test_event_code'] ?? null) {
            $payload['test_event_code'] = $test;
        }

        $res = Http::timeout(10)->post("https://graph.facebook.com/v19.0/{$pixel}/events?access_token=" . urlencode($token), $payload);
        if (!$res->successful()) {
            Log::warning('Facebook CAPI failed', ['status' => $res->status()]);
            $this->release(60);
        }
    }
}
