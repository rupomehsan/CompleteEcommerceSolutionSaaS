<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Upgrades a database created BEFORE the SaaS change (the current live shop):
 * adds tenant_id and the per-shop indexes to every business table.
 *
 * On fresh installs this is a no-op: the create_* migrations already contain
 * tenant_id (and they run after this file, so their tables don't exist yet).
 * The data itself is assigned to a shop by `php artisan saas:adopt-existing-shop`.
 */
return new class extends Migration
{
    private array $tables = [
        'users', 'roles', 'user_addresses', 'user_logs', 'user_social_links', 'otp_codes',
        'products', 'product_categories', 'attributes', 'attribute_options',
        'orders', 'order_items', 'customers', 'promo_codes', 'delivery_areas', 'reviews', 'f_a_qs',
        'con_setting_title', 'con_setting_title_values',
        'hero_sections', 'benefit_cards', 'how_it_works_steps', 'testimonials', 'banners',
        'at_a_glance_stats', 'combo_prices', 'content_management_settings', 'faq_headers', 'how_to_gets',
        'order_forms', 'order_guides', 'price_highlights', 'product_details', 'product_galleries',
        'product_use_benefits', 'trust_strip_items', 'video_bottom_texts', 'why_from_uses',
        'blogs', 'blog_categories', 'blog_tags', 'blog_blog_tags', 'blog_writers',
    ];

    /** index name => [table, columns, unique] */
    private array $indexes = [
        'users_tenant_id_email_unique'           => ['users', ['tenant_id', 'email'], true],
        'promo_codes_tenant_id_code_unique'      => ['promo_codes', ['tenant_id', 'code'], true],
        'orders_tenant_id_created_at_index'      => ['orders', ['tenant_id', 'created_at'], false],
        'orders_tenant_id_order_status_index'    => ['orders', ['tenant_id', 'order_status'], false],
        'products_tenant_id_status_index'        => ['products', ['tenant_id', 'status'], false],
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'tenant_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->unsignedBigInteger('tenant_id')->nullable()->index();
                });
            }
        }

        foreach ($this->indexes as $name => [$table, $columns, $unique]) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'tenant_id') || $this->hasIndex($table, $name)) {
                continue;
            }

            try {
                Schema::table($table, fn (Blueprint $t) => $unique ? $t->unique($columns, $name) : $t->index($columns, $name));
            } catch (\Throwable $e) {
                // e.g. duplicate e-mails in old data: keep going, report it
                Log::warning("SaaS migration: could not add index {$name}: " . $e->getMessage());
            }
        }
    }

    public function down(): void
    {
        // Intentionally empty: removing tenant_id would destroy the shop separation.
    }

    private function hasIndex(string $table, string $name): bool
    {
        return !empty(DB::select('SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?', [$name]));
    }
};
