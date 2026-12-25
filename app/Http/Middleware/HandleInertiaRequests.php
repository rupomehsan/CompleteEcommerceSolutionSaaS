<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            // SaaS: "Powered by" badge for plans without remove_branding
            // Storefront customer (Professional shops): who is signed in on this shop, if anyone
            'customer' => function () {
                if (!tenancy()->check() || !\Illuminate\Support\Facades\Auth::guard('customer')->check()) {
                    return null;
                }
                $c = \Illuminate\Support\Facades\Auth::guard('customer')->user();

                $p = $c->profile;   // the saved delivery place lives on the CRM profile

                return ['name' => $c->name, 'phone' => $c->phone, 'email' => $c->email, 'division' => $p?->division, 'district' => $p?->district, 'thana' => $p?->thana, 'address' => $p?->address];
            },
            // Home page template of the shop (config/templates.php); ?tpl=t3 previews another one without saving
            'homeTemplate' => fn () => tenancy()->check() ? \App\Support\HomeTemplate::active(is_string($request->query('tpl')) ? $request->query('tpl') : null) : null,
            'saas' => fn () => [
                'show_branding' => tenancy()->check() && !\App\Tenancy\PlanLimits::feature('remove_branding'),
                'signup_url'    => central_url('/signup'),
            ],
        ]);
    }
}
