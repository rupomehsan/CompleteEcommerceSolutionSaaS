<?php

namespace Modules\Management\MarketingManagement\Marketing\Database\Models;

use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    use \App\Tenancy\Concerns\BelongsToTenant;
    use \App\Support\BumpsShopCache;      // a change here drops the shop's read cache

    protected $table = 'marketing_configs';
    protected $guarded = [];
    protected $casts = ['data' => 'array'];

    /** Keys the shop owner may save. type: public = sent to the storefront, secret = server only */
    public const FIELDS = [
        'facebook_pixel_id' => 'public', 'fb_domain_verification' => 'public',
        'tiktok_pixel_id' => 'public', 'google_analytics_id' => 'public',
        'gtm_id' => 'public', 'google_ads_id' => 'public', 'google_ads_label' => 'public',
        'pinterest_tag_id' => 'public', 'snapchat_pixel_id' => 'public',
        'head_script' => 'public', 'body_script' => 'public',
        'whatsapp_number' => 'public', 'whatsapp_message' => 'public',
        'messenger_page' => 'public', 'call_number' => 'public',
        'chat_buttons' => 'public', 'share_buttons' => 'public', 'capture_leads' => 'public',
        'og_image' => 'public',
        'fb_capi_token' => 'secret', 'fb_test_event_code' => 'secret',
    ];

    public function secretValues(): array
    {
        if (!$this->secrets) return [];
        try { return json_decode(decrypt($this->secrets), true) ?: []; } catch (\Throwable $e) { return []; }
    }

    public static function current(): self
    {
        return static::firstOrCreate([], ['data' => []]);
    }

    public static function secret(string $key): ?string
    {
        return static::current()->secretValues()[$key] ?? null;
    }
}
