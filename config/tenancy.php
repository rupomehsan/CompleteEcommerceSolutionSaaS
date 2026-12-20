<?php

$base = env('TENANCY_BASE_DOMAIN', 'localhost');

return [

    /*
    |--------------------------------------------------------------------------
    | Base domain
    |--------------------------------------------------------------------------
    | Every shop lives at {slug}.{base_domain}. Locally use "localhost":
    | Chrome/Edge resolve *.localhost to 127.0.0.1, so http://demo.localhost:8000
    | works without editing the hosts file.
    */
    'base_domain' => $base,

    /*
    |--------------------------------------------------------------------------
    | Central domains
    |--------------------------------------------------------------------------
    | Hosts that belong to the platform itself (marketing, signup, platform
    | admin). No shop is resolved on these hosts.
    */
    'central_domains' => array_values(array_filter(array_map('trim', explode(',',
        env('TENANCY_CENTRAL_DOMAINS', implode(',', [$base, 'www.' . $base, 'platform.' . $base, '127.0.0.1']))
    )))),

    // Platform's own site (landing, signup, payment IPN). Set it when the base
    // domain itself runs something else, e.g. https://app.softvanta.info
    'central_url' => env('TENANCY_CENTRAL_URL'),

    // Host that serves the platform admin API (/api/platform/*)
    'platform_domain' => env('TENANCY_PLATFORM_DOMAIN', 'platform.' . $base),

    // Used later for custom-domain verification (phase 7)
    'server_ip'    => env('TENANCY_SERVER_IP'),
    'cname_target' => 'shops.' . $base,
    // TXT record name prefix for custom-domain verification: _{prefix}-verify.example.com
    'verify_prefix' => env('TENANCY_VERIFY_PREFIX', 'saas'),

    // Nobody may register these as a shop sub-domain
    // plus TENANCY_RESERVED_SLUGS (comma list) for sub-domains already used on the server, e.g. ecom,myvocab
    'reserved_slugs' => array_values(array_unique(array_merge([
        'www', 'admin', 'api', 'app', 'platform', 'billing', 'mail', 'help',
        'support', 'status', 'cdn', 'static', 'shops', 'assets', 'storage',
    ], array_filter(array_map('trim', explode(',', (string) env('TENANCY_RESERVED_SLUGS', ''))))))),

    'trial_days'       => 14,
    'grace_days'       => 7,
    'purge_after_days' => 90,

    // Public order form: orders per minute per shop + visitor IP
    'orders_per_minute' => (int) env('TENANCY_ORDERS_PER_MINUTE', 5),

    // Who gets an e-mail when a queued job fails (empty = log only)
    'alert_email' => env('SAAS_ALERT_EMAIL'),

    // Minutes a host → tenant lookup is cached
    'host_cache_minutes' => 10,

    /*
    |--------------------------------------------------------------------------
    | Global seeders
    |--------------------------------------------------------------------------
    | Platform-wide data, seeded once (not per shop).
    */
    'global_seeders' => [
        \Modules\Management\UserManagement\Role\Database\Seeders\PermissionSeeder::class,
        \Modules\Management\SaaSManagement\Plan\Database\Seeders\Seeder::class,
        \Modules\Management\SaaSManagement\PlatformAdmin\Database\Seeders\Seeder::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Demo seeders (local demo shops only — never for real signups)
    |--------------------------------------------------------------------------
    | Roles plus demo accounts with known passwords (superadmin@gmail.com…).
    | Signup creates its own Owner / Manager / Staff roles and owner user.
    */
    'demo_seeders' => [
        \Modules\Management\UserManagement\Role\Database\Seeders\Seeder::class,
        \Modules\Management\UserManagement\User\Database\Seeders\Seeder::class,
        \Modules\Management\CustomerManagement\Customer\Database\Seeders\Seeder::class,
        \Modules\Management\OrderManagement\Order\Database\Seeders\Seeder::class,
        \Modules\Management\ReviewManagement\Review\Database\Seeders\Seeder::class,
        \Modules\Management\CMSManagement\Testimonial\Database\Seeders\Seeder::class,
        \Modules\Management\CMSManagement\HowItWorksStep\Database\Seeders\Seeder::class,
        \Modules\Management\CMSManagement\BenefitCard\Database\Seeders\Seeder::class,
        \Modules\Management\CMSManagement\Banner\Database\Seeders\Seeder::class,
        \Modules\Management\PromoCodeManagement\PromoCode\Database\Seeders\Seeder::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Provision seeders
    |--------------------------------------------------------------------------
    | Default content every new shop starts with (settings, CMS sections, FAQ,
    | demo product). They run inside tenancy()->runAs($tenant, ...), so
    | tenant_id is filled in automatically. Categories before products.
    */
    'provision_seeders' => [
        \Modules\Management\SettingManagement\WebsiteSettings\Database\Seeders\Seeder::class,
        \Modules\Management\CMSManagement\HeroSection\Database\Seeders\Seeder::class,
        \Modules\Management\FAQManagement\FAQ\Database\Seeders\Seeder::class,
        \Modules\Management\DeliveryManagement\DeliveryArea\Database\Seeders\Seeder::class,
        \Modules\Management\ProductManagement\ProductCategory\Database\Seeders\Seeder::class,
        \Modules\Management\ProductManagement\Attribute\Database\Seeders\Seeder::class,
        \Modules\Management\ProductManagement\Product\Database\Seeders\Seeder::class,
    ],
];
