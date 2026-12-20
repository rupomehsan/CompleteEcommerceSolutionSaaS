<?php

namespace Tests\Feature\Saas;

use Modules\Management\FAQManagement\FAQ\Database\Models\Model as Faq;
use Tests\TenancyTestCase;

/** F1.3 — the host decides which shop a request belongs to. */
class IdentifyTenantTest extends TenancyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_unknown_shop_returns_404(): void
    {
        $this->getJson($this->shopUrl('does-not-exist', 'api/v1/public/faqs'))->assertNotFound();
        $this->get($this->shopUrl('does-not-exist', '/'))->assertNotFound();
    }

    public function test_nested_subdomain_is_not_a_shop(): void
    {
        $this->makeTenant('nest');
        $this->getJson('http://a.nest.localhost/api/v1/public/faqs')->assertNotFound();
    }

    public function test_central_host_has_no_shop(): void
    {
        $this->get($this->centralUrl('/'))->assertOk()->assertSee('/signup', false);
        $this->assertNull(tenant());
    }

    public function test_shop_host_serves_the_storefront(): void
    {
        $tenant = $this->makeTenant('front');
        $this->get($this->shopUrl($tenant, '/'))->assertOk();
        $this->assertNull(tenant(), 'context is restored after the request');
    }

    public function test_suspended_shop_closes_storefront_but_not_admin(): void
    {
        $tenant = $this->makeTenant('closed', 'suspended');

        $this->get($this->shopUrl($tenant, '/'))->assertStatus(402)->assertSee('সাময়িকভাবে বন্ধ');
        $this->getJson($this->shopUrl($tenant, 'api/v1/public/faqs'))->assertStatus(402);
        $this->get($this->shopUrl($tenant, 'admin'))->assertOk();
    }

    public function test_custom_domain_resolves_only_when_verified(): void
    {
        $tenant = $this->makeTenant('custom');
        tenancy()->runAs($tenant, fn () => Faq::create(['question' => 'Custom Q?', 'answer' => 'A', 'is_active' => 'yes', 'status' => 'active']));

        $tenant->domains()->create(['domain' => 'rupomwatch.test', 'verified_at' => now()]);
        $tenant->domains()->create(['domain' => 'unverified.test']);

        $this->getJson('http://rupomwatch.test/api/v1/public/faqs')->assertOk()->assertJsonFragment(['question' => 'Custom Q?']);
        $this->getJson('http://unverified.test/api/v1/public/faqs')->assertNotFound();
    }

    public function test_logs_carry_the_shop(): void
    {
        $tenant = $this->makeTenant('logged');
        $context = null;
        \Illuminate\Support\Facades\Log::listen(function ($event) use (&$context) {
            if ($event->message === 'saas-log-check') {
                $context = $event->context;
            }
        });
        \Illuminate\Support\Facades\Route::get('/__saas-log-check', function () {
            \Illuminate\Support\Facades\Log::info('saas-log-check');
            return 'ok';
        });

        $this->get($this->shopUrl($tenant, '__saas-log-check'))->assertOk();

        $this->assertSame($tenant->id, $context['tenant_id'] ?? null);
        $this->assertSame('logged', $context['tenant'] ?? null);
    }
}
