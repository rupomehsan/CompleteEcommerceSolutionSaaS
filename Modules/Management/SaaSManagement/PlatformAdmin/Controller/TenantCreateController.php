<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Http\Middleware\IdentifyTenant;
use App\Tenancy\DomainVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Tenant\Actions\RegisterTenant;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\SaaSManagement\Tenant\Database\Models\TenantDomainModel as Domain;

/**
 * Platform owner: add a shop for a customer, and manage a shop's own domains.
 *
 * Every shop gets {slug}.{base_domain}. A customer's own domain comes on top of
 * that. The platform owner vouches for it, so no TXT proof is asked; it becomes
 * the shop's main address once its DNS points to this server.
 */
class TenantCreateController extends BaseController
{
    public const MAX_CUSTOM_DOMAINS = 5;

    public function __construct(protected DomainVerifier $dns)
    {
    }

    public function store(Request $request)
    {
        $request->merge(['domain' => DomainVerifier::normalise((string) $request->input('domain')) ?: null]);

        $data = $request->validate([
            'shop_name'     => 'required|string|max:150',
            'slug'          => ['required', 'string', function ($attr, $value, $fail) {
                if ($problem = RegisterTenant::slugProblem($value)) {
                    $fail($problem);
                }
            }],
            'domain'        => ['nullable', 'string', fn ($attr, $value, $fail) => ($p = DomainVerifier::problem($value)) ? $fail($p) : null],
            'owner_name'    => 'required|string|max:30',
            'email'         => 'required|email|max:50',
            'phone'         => 'required|string|max:20',
            'password'      => 'required|string|min:8|max:100',
            'plan'          => ['required', Rule::exists('plans', 'slug')->where('is_active', true)],
            'billing_cycle' => 'required|in:monthly,yearly',
            'paid'          => 'boolean',
        ]);

        if ($data['domain'] && !Plan::where('slug', $data['plan'])->first()->limit('custom_domain')) {
            return $this->fail('domain', 'এই প্ল্যানে নিজের ডোমেইন নেই। Medium বা Professional বেছে নিন, অথবা ডোমেইন খালি রাখুন।');
        }

        ['tenant' => $tenant] = RegisterTenant::execute($data);
        $domain = $data['domain'] ? $this->addDomain($tenant, $data['domain']) : null;

        Audit::record($request->user('sanctum')->id, 'tenant.create', $tenant->id, [
            'slug' => $tenant->slug, 'plan' => $data['plan'], 'paid' => (bool) ($data['paid'] ?? false), 'domain' => $data['domain'],
        ]);

        $tenant = $tenant->fresh('plan');

        return messageResponse('শপ তৈরি হয়েছে', [
            'id'        => $tenant->id,
            'name'      => $tenant->name,
            'shop_url'  => tenant_url($tenant, '/'),
            'admin_url' => tenant_url($tenant, '/login'),
            'email'     => $data['email'],
            'domain'    => $domain ? $this->present($domain) : null,
        ], 201);
    }

    /* ─────────────────────────── a shop's domains ─────────────────────────── */

    public function domains(int $id)
    {
        return entityResponse($this->list(Tenant::findOrFail($id)));
    }

    public function storeDomain(Request $request, int $id)
    {
        $tenant = Tenant::with('plan')->findOrFail($id);
        $host   = DomainVerifier::normalise((string) $request->input('domain'));

        if ($problem = DomainVerifier::problem($host)) {
            return $this->fail('domain', $problem);
        }
        if (!$tenant->allowsCustomDomain()) {
            return $this->fail('domain', 'এই শপের প্ল্যানে নিজের ডোমেইন নেই। আগে প্ল্যান বদলান।');
        }
        if ($tenant->domains()->get()->reject->isPlatformSubdomain()->count() >= self::MAX_CUSTOM_DOMAINS) {
            return $this->fail('domain', 'সর্বোচ্চ ' . self::MAX_CUSTOM_DOMAINS . 'টি নিজের ডোমেইন যোগ করা যায়।');
        }

        $domain = $this->addDomain($tenant, $host);
        $this->audit($request, 'domain.add', $tenant, $host);

        return messageResponse($domain->is_primary
            ? 'ডোমেইন যোগ হয়েছে, এখন এটাই শপের প্রধান ঠিকানা।'
            : 'ডোমেইন যোগ হয়েছে। এবার DNS রেকর্ড বসান।', $this->list($tenant), 201);
    }

    /** Main address of the shop: every link and e-mail uses it. */
    public function primaryDomain(Request $request, int $id, int $domainId)
    {
        $tenant = Tenant::with('plan')->findOrFail($id);
        $domain = $tenant->domains()->findOrFail($domainId);

        if (!$domain->isPlatformSubdomain() && !$tenant->allowsCustomDomain()) {
            return $this->fail('domain', 'এই শপের প্ল্যানে নিজের ডোমেইন নেই।');
        }
        // A wrong main address would break every link to the shop: ask before trusting it
        if (!$domain->isPlatformSubdomain() && !$request->boolean('force') && !$this->dns->pointsHere($domain->domain)) {
            return messageResponse('এই ডোমেইনের DNS এখনো আমাদের সার্ভারে আসছে না।', ['code' => 'dns_not_ready'], 422, 'error');
        }

        $this->makePrimary($tenant, $domain);
        $this->audit($request, 'domain.primary', $tenant, $domain->domain);

        return messageResponse('প্রধান ঠিকানা বদলানো হয়েছে', $this->list($tenant));
    }

    public function destroyDomain(Request $request, int $id, int $domainId)
    {
        $tenant = Tenant::findOrFail($id);
        $domain = $tenant->domains()->findOrFail($domainId);

        if ($domain->isPlatformSubdomain()) {
            return $this->fail('domain', 'সিস্টেমের সাবডোমেইন মোছা যায় না।');
        }

        $domain->delete();
        IdentifyTenant::forgetHost($domain->domain);
        if ($domain->is_primary) {
            $tenant->domains()->where('domain', $tenant->slug . '.' . config('tenancy.base_domain'))->update(['is_primary' => true]);
        }
        $this->audit($request, 'domain.remove', $tenant, $domain->domain);

        return messageResponse('ডোমেইন সরানো হয়েছে', $this->list($tenant));
    }

    /* ─────────────────────────────── helpers ──────────────────────────────── */

    private function addDomain(Tenant $tenant, string $host): Domain
    {
        $domain = $tenant->domains()->create([
            'domain'             => $host,
            'is_primary'         => false,
            'verification_token' => 'saas-' . Str::random(32),
            'verified_at'        => now(),                              // vouched for by the platform owner
        ]);
        IdentifyTenant::forgetHost($host);

        if ($this->dns->pointsHere($host)) {
            $this->makePrimary($tenant, $domain);
        }

        return $domain->fresh();
    }

    private function makePrimary(Tenant $tenant, Domain $domain): void
    {
        $tenant->domains()->update(['is_primary' => false]);
        $domain->update(['is_primary' => true, 'verified_at' => $domain->verified_at ?? now()]);
        IdentifyTenant::forgetHost($domain->domain);
    }

    private function list(Tenant $tenant)
    {
        return $tenant->domains()->orderByDesc('is_primary')->orderBy('id')->get()->map(fn (Domain $d) => $this->present($d));
    }

    private function present(Domain $d): array
    {
        return [
            'id'         => $d->id,
            'domain'     => $d->domain,
            'is_primary' => $d->is_primary,
            'verified'   => (bool) $d->verified_at,
            'system'     => $d->isPlatformSubdomain(),
            'dns'        => $d->isPlatformSubdomain() ? [] : $d->dnsRecords(),
        ];
    }

    private function fail(string $field, string $message)
    {
        return response()->json(['status' => 'error', 'message' => $message, 'errors' => [$field => [$message]]], 422);
    }

    private function audit(Request $request, string $action, Tenant $tenant, string $domain): void
    {
        Audit::record($request->user('sanctum')->id, $action, $tenant->id, ['domain' => $domain]);
    }
}
