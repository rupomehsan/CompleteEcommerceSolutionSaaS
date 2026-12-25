<?php

namespace Modules\Management\SettingManagement\WebsiteTemplate\Controller;

use App\Http\Controllers\Controller as Base;
use App\Support\CurrentPackage;
use App\Support\HomeTemplate;
use Illuminate\Http\Request;

/** Settings → Website Template: five home page looks for the shop's package; the owner activates one. */
class Controller extends Base
{
    public function index()
    {
        return $this->payload();
    }

    public function activate(Request $request)
    {
        $data = $request->validate(['key' => ['required', 'string', 'in:' . implode(',', HomeTemplate::keys())]]);

        HomeTemplate::save($data['key']);

        return $this->payload('Template activated. Your home page now uses it.');
    }

    private function payload(?string $message = null)
    {
        $active = HomeTemplate::saved();

        return response()->json(array_filter([
            'status'  => 'success',
            'message' => $message,
            'data'    => [
                'active'    => $active,
                'package'   => CurrentPackage::key(),
                'templates' => collect(config('templates.templates'))->map(fn ($t, $key) => $t + ['key' => $key, 'active' => $key === $active])->values(),
            ],
        ]));
    }
}
