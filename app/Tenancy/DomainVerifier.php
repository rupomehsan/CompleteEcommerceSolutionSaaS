<?php

namespace App\Tenancy;

use Modules\Management\SaaSManagement\Tenant\Database\Models\TenantDomainModel as Domain;

/**
 * Custom-domain ownership check by DNS TXT record:
 *
 *   _{prefix}-verify.rupomwatch.com   TXT   "{verification_token}"
 *
 * TXT works even behind Cloudflare's proxy (A/CNAME answers would show
 * Cloudflare's IPs). The DNS lookup is swappable for tests.
 */
class DomainVerifier
{
    /** @var callable(string): array<int, string>  host → TXT values */
    protected $lookup;

    /** @var callable(string): array<int, string>  host → A addresses and CNAME targets */
    protected $pointers;

    public function __construct(?callable $lookup = null, ?callable $pointers = null)
    {
        $this->pointers = $pointers ?? static function (string $host): array {
            $records = @dns_get_record($host, DNS_A | DNS_CNAME) ?: [];

            return array_values(array_filter(array_map(fn ($r) => $r['ip'] ?? $r['target'] ?? null, $records)));
        };
        $this->lookup = $lookup ?? static function (string $host): array {
            $records = @dns_get_record($host, DNS_TXT) ?: [];

            return array_values(array_filter(array_map(fn ($r) => $r['txt'] ?? null, $records)));
        };
    }

    public static function recordName(string $domain): string
    {
        return '_' . config('tenancy.verify_prefix', 'saas') . '-verify.' . $domain;
    }

    public function verify(Domain $domain): bool
    {
        if ($domain->verified_at) {
            return true;
        }

        $values = ($this->lookup)(self::recordName($domain->domain));
        $ok     = in_array($domain->verification_token, array_map('trim', $values), true);

        if ($ok) {
            $domain->update(['verified_at' => now()]);
            \App\Http\Middleware\IdentifyTenant::forgetHost($domain->domain);
        }

        return $ok;
    }

    /**
     * Do visitors of this host already reach our server? A domain behind a proxy
     * (Cloudflare) shows the proxy's address, so "no" does not prove it is wrong.
     */
    public function pointsHere(string $host): bool
    {
        $targets = array_filter([config('tenancy.server_ip'), strtolower((string) config('tenancy.cname_target'))]);

        return (bool) array_intersect($targets, array_map(fn ($t) => strtolower(rtrim($t, '.')), ($this->pointers)($host)));
    }

    /** Normalise user input: "https://WWW.Shop.com/path" → "www.shop.com". */
    public static function normalise(string $input): string
    {
        $host = strtolower(trim($input));
        $host = preg_replace('#^[a-z]+://#', '', $host);
        $host = explode('/', $host)[0];
        $host = explode(':', $host)[0];

        return rtrim($host, '.');
    }

    /** Why a domain cannot be added, or null. */
    public static function problem(string $host): ?string
    {
        $base = strtolower(config('tenancy.base_domain'));

        if (!preg_match('/^(?=.{4,191}$)([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/', $host)) {
            return 'সঠিক ডোমেইন দিন, যেমন rupomwatch.com';
        }
        if ($host === $base || str_ends_with($host, '.' . $base) || in_array($host, config('tenancy.central_domains', []), true)) {
            return 'প্ল্যাটফর্মের নিজের ডোমেইন যোগ করা যাবে না।';
        }
        if (Domain::where('domain', $host)->exists()) {
            return 'এই ডোমেইন আগেই অন্য কোনো শপে যোগ করা হয়েছে।';
        }

        return null;
    }
}
