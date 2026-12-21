<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\Model as PlatformAdmin;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

class Controller extends BaseController
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = PlatformAdmin::where('email', $data['email'])->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return messageResponse('ইমেইল বা পাসওয়ার্ড সঠিক নয়।', [], 401, 'error');
        }

        $admin->tokens()->delete();                       // one active session per admin

        return messageResponse('Successfully logged in', [
            'access_token' => $admin->createToken('platform')->plainTextToken,
            'admin'        => $admin,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user('sanctum')?->currentAccessToken()?->delete();

        return messageResponse('Logged out');
    }

    public function me(Request $request)
    {
        return entityResponse($request->user('sanctum'));
    }

    /** The public demo shop of each package, in package order (config tenancy.demo_shops). */
    public function demoShops()
    {
        $shops = Tenant::with('plan:id,name,package,price_monthly')->whereIn('slug', config('tenancy.demo_shops'))->get()->keyBy('slug');

        return entityResponse(collect(config('tenancy.demo_shops'))
            ->filter(fn ($slug) => $shops->has($slug))
            ->map(fn ($slug, $package) => [
                'id'       => $shops[$slug]->id,
                'name'     => $shops[$slug]->name,
                'package'  => $package,
                'label'    => config("packages.packages.$package.label"),
                'price'    => $shops[$slug]->plan?->price_monthly,
                'shop_url' => tenant_url($shops[$slug], '/'),
            ])->values());
    }

    /** All shops (central mode: no tenant filter). */
    public function tenants(Request $request)
    {
        $tenants = Tenant::query()
            ->with(['plan:id,name,slug,package', 'domains:id,tenant_id,domain,is_primary,verified_at'])
            ->when($request->input('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->input('search'), fn ($q, $s) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$s}%")
                ->orWhere('slug', 'like', "%{$s}%")
                ->orWhere('owner_email', 'like', "%{$s}%")
                ->orWhere('owner_phone', 'like', "%{$s}%")
                ->orWhereHas('domains', fn ($q) => $q->where('domain', 'like', "%{$s}%"))))
            ->orderByDesc('id')
            ->paginate(min(100, max(1, (int) $request->input('limit', 10))));

        return entityResponse($tenants->toArray() + [
            'counts' => Tenant::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }
}
