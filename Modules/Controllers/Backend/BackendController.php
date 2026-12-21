<?php

namespace Modules\Controllers\Backend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class BackendController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function AdminPanel(Request $request)
    {
        // On the main domain the same panel shows the platform owner's pages
        $platform = $request->getHost() === config('tenancy.platform_domain');

        // www. and other central hosts: send the owner to the one address that works
        if (!$platform && !tenancy()->check()) {
            return redirect()->away(platform_url('/admin'));
        }

        return view('backend.app', ['context' => $platform ? 'platform' : 'shop']);
    }
}
