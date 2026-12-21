<?php

namespace Modules\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Support\CurrentPackage;
use Inertia\Inertia;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

class FrontendController extends Controller
{
    public function HomePage()
    {
        // Central domain (no shop): the platform's marketing homepage
        if (!tenancy()->check()) {
            return $this->marketingHome();
        }

        // The shop's package decides which home page it has
        $storefront = CurrentPackage::storefront();

        return $storefront === 'business'
            ? app(BusinessController::class)->home()
            : Inertia::render(config("packages.storefronts.$storefront"));
    }

    private function marketingHome()
    {
        // package => demo shop link, only for demo shops that are open
        $open  = Tenant::with('plan')->whereIn('slug', config('tenancy.demo_shops'))->whereIn('status', ['trialing', 'active', 'past_due'])->get()->keyBy('slug');
        $demos = collect(config('tenancy.demo_shops'))->filter(fn ($slug) => $open->has($slug))->map(fn ($slug) => tenant_url($open[$slug], '/'));

        return response()->view('saas.marketing.home', [
            'plans'      => Plan::active()->orderBy('sort_order')->get(),
            'demos'      => $demos,
            'demoUrl'    => $demos['medium'] ?? $demos->first(),
            'signupUrl'  => central_url('/signup'),
            'baseDomain' => config('tenancy.base_domain'),
            'trialDays'  => (int) (Plan::active()->max('trial_days') ?: config('tenancy.trial_days')),
            // local development only: quick links to the demo shops
            'devShops'   => app()->isLocal() ? Tenant::orderBy('id')->limit(10)->get(['name', 'slug']) : collect(),
        ]);
    }
}
