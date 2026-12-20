<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;

/** Serves the platform admin SPA (resources/js/platform) on platform.{base_domain}. */
class PlatformAppController extends BaseController
{
    public function __invoke()
    {
        return view('platform.app');
    }
}
