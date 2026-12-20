<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * GET /health — for uptime monitors (UptimeRobot, BetterStack…).
 * 200 when the database and cache answer, 503 otherwise. No secrets.
 */
class HealthController extends BaseController
{
    public function __invoke()
    {
        $checks = [];

        try {
            DB::select('select 1');
            $checks['database'] = 'ok';
        } catch (\Throwable) {
            $checks['database'] = 'fail';
        }

        try {
            Cache::put('health-check', 1, 10);
            $checks['cache'] = Cache::get('health-check') === 1 ? 'ok' : 'fail';
        } catch (\Throwable) {
            $checks['cache'] = 'fail';
        }

        try {
            $checks['failed_jobs'] = DB::table('failed_jobs')->count();
        } catch (\Throwable) {
            $checks['failed_jobs'] = null;
        }

        $healthy = $checks['database'] === 'ok' && $checks['cache'] === 'ok';

        return response()->json(['status' => $healthy ? 'ok' : 'fail', 'checks' => $checks, 'time' => now()->toIso8601String()], $healthy ? 200 : 503);
    }
}
