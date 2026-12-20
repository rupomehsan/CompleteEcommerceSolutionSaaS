<?php

namespace Modules\Management\SaaSManagement\Tenant\Controller;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\SaaSManagement\Tenant\Database\Models\TenantDomainModel as Domain;

/**
 * GET /internal/tls-check?domain=…   (Caddy on-demand TLS "ask" endpoint)
 *
 * Caddy only requests a certificate when this answers 200, so nobody can make
 * the server burn Let's Encrypt quota for random hostnames. Local calls only.
 */
class TlsCheckController extends BaseController
{
    public function __invoke(Request $request)
    {
        if (!in_array($request->ip(), ['127.0.0.1', '::1'], true)) {
            abort(404);
        }

        $host = strtolower((string) $request->query('domain'));
        $base = strtolower(config('tenancy.base_domain'));

        $allowed = Domain::where('domain', $host)->whereNotNull('verified_at')->exists()
            || in_array($host, config('tenancy.central_domains', []), true)
            || (str_ends_with($host, '.' . $base) && Tenant::where('slug', substr($host, 0, -strlen('.' . $base)))->exists());

        return response($allowed ? 'ok' : 'no', $allowed ? 200 : 404);
    }
}
