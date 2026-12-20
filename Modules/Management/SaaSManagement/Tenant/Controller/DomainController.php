<?php

namespace Modules\Management\SaaSManagement\Tenant\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Http\Middleware\IdentifyTenant;
use App\Tenancy\DomainVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\SaaSManagement\Tenant\Database\Models\TenantDomainModel as Domain;

/**
 * Merchant's custom domains (shop domain, logged in, plan feature custom_domain):
 *   GET    /api/v1/saas/domains
 *   POST   /api/v1/saas/domains                {domain}
 *   POST   /api/v1/saas/domains/{id}/verify
 *   POST   /api/v1/saas/domains/{id}/primary
 *   DELETE /api/v1/saas/domains/{id}
 */
class DomainController extends BaseController
{
    public function __construct(protected DomainVerifier $verifier)
    {
    }

    public function index()
    {
        $tenant = tenant();

        return entityResponse([
            'domains'      => $tenant->domains()->orderByDesc('is_primary')->orderBy('id')->get()
                ->map(fn (Domain $d) => $this->present($d, $tenant)),
            'instructions' => [
                'cname_target' => config('tenancy.cname_target'),
                'server_ip'    => config('tenancy.server_ip'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $host = DomainVerifier::normalise((string) $request->input('domain'));

        if ($problem = DomainVerifier::problem($host)) {
            return response()->json(['status' => 'error', 'message' => $problem, 'errors' => ['domain' => [$problem]]], 422);
        }
        if (tenant()->domains()->count() >= 6) {
            return messageResponse('সর্বোচ্চ ৫টি কাস্টম ডোমেইন যোগ করা যায়।', [], 422, 'error');
        }

        $domain = tenant()->domains()->create([
            'domain'             => $host,
            'is_primary'         => false,
            'verification_token' => 'saas-' . Str::random(32),
        ]);

        return messageResponse('ডোমেইন যোগ হয়েছে। এখন DNS রেকর্ডগুলো যোগ করে "যাচাই করুন" চাপুন।', $this->present($domain, tenant()), 201);
    }

    public function verify(int $id)
    {
        $domain = $this->find($id);

        return $this->verifier->verify($domain)
            ? messageResponse('ডোমেইন যাচাই হয়েছে ✓', $this->present($domain->fresh(), tenant()))
            : messageResponse('TXT রেকর্ড এখনো পাওয়া যায়নি। DNS আপডেট হতে কয়েক মিনিট থেকে কয়েক ঘণ্টা লাগতে পারে।', $this->present($domain, tenant()), 422, 'error');
    }

    public function primary(int $id)
    {
        $domain = $this->find($id);
        if (!$domain->verified_at) {
            return messageResponse('আগে ডোমেইনটি যাচাই করুন।', [], 422, 'error');
        }

        tenant()->domains()->update(['is_primary' => false]);
        $domain->update(['is_primary' => true]);

        return messageResponse('প্রধান ডোমেইন বদলানো হয়েছে', $this->present($domain->fresh(), tenant()));
    }

    public function destroy(int $id)
    {
        $domain = $this->find($id);

        if ($this->isPlatformSubdomain($domain, tenant())) {
            return messageResponse('প্ল্যাটফর্মের সাবডোমেইন মুছে ফেলা যায় না।', [], 422, 'error');
        }

        $wasPrimary = $domain->is_primary;
        $domain->delete();
        IdentifyTenant::forgetHost($domain->domain);

        if ($wasPrimary) {
            tenant()->domains()->where('domain', tenant()->slug . '.' . config('tenancy.base_domain'))->update(['is_primary' => true]);
        }

        return messageResponse('ডোমেইন মুছে ফেলা হয়েছে');
    }

    private function find(int $id): Domain
    {
        return tenant()->domains()->findOrFail($id);         // only this shop's domains
    }

    private function isPlatformSubdomain(Domain $domain, Tenant $tenant): bool
    {
        return $domain->domain === $tenant->slug . '.' . config('tenancy.base_domain');
    }

    private function present(Domain $d, Tenant $tenant): array
    {
        $platform = $this->isPlatformSubdomain($d, $tenant);

        return [
            'id'          => $d->id,
            'domain'      => $d->domain,
            'is_primary'  => $d->is_primary,
            'verified'    => (bool) $d->verified_at,
            'verified_at' => $d->verified_at,
            'platform'    => $platform,
            'dns'         => $platform ? null : [
                ['type' => 'TXT', 'name' => DomainVerifier::recordName($d->domain), 'value' => $d->verification_token],
                ['type' => 'CNAME', 'name' => $d->domain, 'value' => config('tenancy.cname_target'), 'note' => 'সাবডোমেইন (www.…) হলে'],
                ['type' => 'A', 'name' => $d->domain, 'value' => config('tenancy.server_ip') ?: 'SERVER_IP', 'note' => 'মূল ডোমেইন (rupomwatch.com) হলে'],
            ],
        ];
    }
}
