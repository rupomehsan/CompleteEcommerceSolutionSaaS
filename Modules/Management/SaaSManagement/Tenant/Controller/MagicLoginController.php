<?php

namespace Modules\Management\SaaSManagement\Tenant\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Tenancy\MagicLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel;
use Modules\Management\UserManagement\User\Database\Models\Model as User;

/**
 * GET /saas/magic-login/{user}?…&signature=  (shop domain, signed, 5 min, one use)
 * Issues a Passport token and hands it to the admin SPA via localStorage.
 */
class MagicLoginController extends BaseController
{
    public function __invoke(Request $request, int $user)
    {
        if (!tenancy()->check()) {
            abort(404);
        }

        // One use only: the first visit claims the signature
        if (!Cache::add('magic-login:' . sha1((string) $request->query('signature')), 1, now()->addMinutes(MagicLink::MINUTES + 5))) {
            return response()->view('saas.link-used', [], 410);
        }

        $account = User::where('status', 'active')->find($user);   // tenant-scoped: only this shop's users
        if (!$account) {
            abort(404);
        }

        $impersonatorId = $request->query('by');
        if ($impersonatorId) {
            AuditLogModel::record((int) $impersonatorId, 'impersonate.login', tenant()->id, ['user_id' => $account->id]);
        }

        return response()
            ->view('saas.magic-login', [
                'token'    => $account->createToken($impersonatorId ? 'impersonation' : 'accessToken')->accessToken,
                'roleId'   => $account->role_id,
                'redirect' => MagicLink::safeRedirect($request->query('redirect')),
            ])
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }
}
