<?php

namespace Modules\Controllers\Frontend;

use App\Http\Controllers\Controller;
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

        return Inertia::render('HomePage/Index', [
            'event' => [
                'title' => 'Home Page',
            ]
        ]);
    }

    private function marketingHome()
    {
        $demo = Tenant::where('slug', 'demo')->whereIn('status', ['trialing', 'active', 'past_due'])->first();

        return response()->view('saas.marketing.home', [
            'plans'      => Plan::active()->orderBy('sort_order')->get(),
            'demoUrl'    => $demo ? tenant_url($demo, '/') : null,
            'signupUrl'  => central_url('/signup'),
            'baseDomain' => config('tenancy.base_domain'),
            'trialDays'  => (int) (Plan::active()->max('trial_days') ?: config('tenancy.trial_days')),
            // local development only: quick links to the demo shops
            'devShops'   => app()->isLocal() ? Tenant::orderBy('id')->limit(10)->get(['name', 'slug']) : collect(),
        ]);
    }
}
