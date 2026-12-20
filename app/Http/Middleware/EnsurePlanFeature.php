<?php

namespace App\Http\Middleware;

use App\Tenancy\PlanLimits;
use Closure;
use Illuminate\Http\Request;

/** Route::post(...)->middleware('plan.feature:custom_domain') */
class EnsurePlanFeature
{
    public function handle(Request $request, Closure $next, string $feature): mixed
    {
        if (!PlanLimits::feature($feature)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'plan_feature',
                'message' => 'এই ফিচারটি আপনার প্ল্যানে নেই। আপগ্রেড করুন।',
            ], 403);
        }

        return $next($request);
    }
}
