<?php

namespace Tests\Feature\Saas;

use App\Tenancy\DomainVerifier;
use Modules\Management\FAQManagement\FAQ\Database\Models\Model as Faq;
use Modules\Management\SaaSManagement\Tenant\Database\Models\TenantDomainModel as Domain;
use Tests\TenancyTestCase;

/** F7.2 — custom domains with DNS TXT verification. */
class CustomDomainTest extends TenancyTestCase
{
    /** @var array<string, array<int,string>> fake DNS: host → TXT values */
    private array $dns = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->app->instance(DomainVerifier::class, new DomainVerifier(fn (string $host) => $this->dns[$host] ?? []));
    }

    private function shopWithOwner(string $slug, string $plan = 'medium'): array
    {
        $shop = $this->makeTenant($slug, 'active', $plan);
        $this->makeOwner($shop);

        return [$shop, $this->loginToken($shop)];
    }

    public function test_add_verify_and_serve_a_custom_domain(): void
    {
        [$shop, $token] = $this->shopWithOwner('dom-a');
        tenancy()->runAs($shop, fn () => Faq::create(['question' => 'Domain Q?', 'answer' => 'A', 'is_active' => 'yes', 'status' => 'active']));
        $api = fn ($p = '') => $this->shopUrl($shop, 'api/v1/saas/domains' . $p);

        $added = $this->freshAuth()->withToken($token)->postJson($api(), ['domain' => 'https://WWW.RupomWatch.test/'])->assertCreated()->json('data');
        $this->assertSame('www.rupomwatch.test', $added['domain']);
        $this->assertSame('_saas-verify.www.rupomwatch.test', $added['dns'][0]['name']);

        // not verified yet: the domain does not serve the shop
        $this->getJson('http://www.rupomwatch.test/api/v1/public/faqs')->assertNotFound();
        $this->freshAuth()->withToken($token)->postJson($api("/{$added['id']}/verify"))->assertStatus(422);

        // DNS record appears → verified → shop is served on the domain
        $this->dns['_saas-verify.www.rupomwatch.test'] = [$added['dns'][0]['value']];
        $this->freshAuth()->withToken($token)->postJson($api("/{$added['id']}/verify"))->assertOk()->assertJsonPath('data.verified', true);
        $this->freshAuth()->getJson('http://www.rupomwatch.test/api/v1/public/faqs')->assertOk()->assertJsonFragment(['question' => 'Domain Q?']);

        // make it primary → links (magic login, mails) use it
        $this->freshAuth()->withToken($token)->postJson($api("/{$added['id']}/primary"))->assertOk();
        $this->assertSame('www.rupomwatch.test', $shop->fresh()->primaryDomain());

        // deleting it falls back to the platform sub-domain
        $this->freshAuth()->withToken($token)->deleteJson($api("/{$added['id']}"))->assertOk();
        $this->assertSame('dom-a.localhost', $shop->fresh()->primaryDomain());
        $this->freshAuth()->getJson('http://www.rupomwatch.test/api/v1/public/faqs')->assertNotFound();
    }

    public function test_domain_rules(): void
    {
        [$shop, $token] = $this->shopWithOwner('dom-b');
        [$other] = $this->shopWithOwner('dom-c');
        $other->domains()->create(['domain' => 'taken.test', 'verified_at' => now()]);
        $add = fn ($d) => $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/saas/domains'), ['domain' => $d]);

        $add('not a domain')->assertStatus(422);
        $add('evil.localhost')->assertStatus(422);              // platform's own domain
        $add('taken.test')->assertStatus(422);                  // another shop's

        // the platform sub-domain cannot be removed
        $platformId = $shop->domains()->where('domain', 'dom-b.localhost')->value('id');
        $this->freshAuth()->withToken($token)->deleteJson($this->shopUrl($shop, "api/v1/saas/domains/{$platformId}"))->assertStatus(422);

        // another shop's domain id is not reachable
        $foreign = $other->domains()->first()->id;
        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, "api/v1/saas/domains/{$foreign}/primary"))->assertNotFound();
    }

    public function test_basic_plan_has_custom_domains(): void
    {
        [$shop, $token] = $this->shopWithOwner('dom-b2', 'basic');

        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/saas/domains'), ['domain' => 'basic-shop.test'])->assertCreated();
    }

    public function test_a_plan_without_the_feature_has_no_custom_domains(): void
    {
        $this->closeFeature('basic', 'custom_domain');
        [$shop, $token] = $this->shopWithOwner('dom-d', 'basic');

        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/saas/domains'), ['domain' => 'shop.test'])
            ->assertForbidden()->assertJsonPath('code', 'plan_feature');
    }

    public function test_scheduled_verification(): void
    {
        $shop = $this->makeTenant('dom-e');
        $domain = $shop->domains()->create(['domain' => 'later.test', 'verification_token' => 'tok-123']);
        $this->dns['_saas-verify.later.test'] = ['tok-123'];

        $this->artisan('saas:verify-domains')->assertSuccessful();

        $this->assertNotNull($domain->fresh()->verified_at);
    }

    public function test_tls_check_endpoint(): void
    {
        $shop = $this->makeTenant('dom-f');
        $shop->domains()->create(['domain' => 'ok.test', 'verified_at' => now()]);
        $shop->domains()->create(['domain' => 'pending.test']);
        $check = fn ($d) => $this->get('http://127.0.0.1/internal/tls-check?domain=' . $d);

        $check('ok.test')->assertOk();
        $check('dom-f.localhost')->assertOk();
        $check('pending.test')->assertNotFound();
        $check('random.example')->assertNotFound();

        // only Caddy on the same machine may ask
        $this->withServerVariables(['REMOTE_ADDR' => '10.1.2.3'])->get('http://127.0.0.1/internal/tls-check?domain=ok.test')->assertNotFound();
    }
}
