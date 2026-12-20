<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;

/** Platform admin: plans and their limits. Plans are deactivated, never deleted. */
class PlanAdminController extends BaseController
{
    public const NUMBER_LIMITS  = ['max_products', 'max_orders_per_month', 'max_staff', 'storage_mb'];
    public const FEATURE_LIMITS = ['custom_domain', 'remove_branding', 'sms_notifications'];

    public function index()
    {
        $counts = Subscription::whereIn('status', ['trialing', 'active', 'past_due'])
            ->selectRaw('plan_id, count(*) c')->groupBy('plan_id')->pluck('c', 'plan_id');

        return entityResponse(Plan::orderBy('sort_order')->get()->map(fn ($p) => $p->toArray() + ['subscribers' => (int) ($counts[$p->id] ?? 0)]));
    }

    public function store(Request $request)
    {
        $plan = Plan::create($this->validated($request));
        Audit::record($request->user('sanctum')->id, 'plan.create', null, ['plan' => $plan->slug]);

        return messageResponse('প্ল্যান তৈরি হয়েছে', $plan, 201);
    }

    public function update(Request $request, int $id)
    {
        $plan = Plan::findOrFail($id);
        $plan->update($this->validated($request, $plan));
        Audit::record($request->user('sanctum')->id, 'plan.update', null, ['plan' => $plan->slug]);

        return messageResponse('প্ল্যান আপডেট হয়েছে', $plan);
    }

    private function validated(Request $request, ?Plan $plan = null): array
    {
        $rules = [
            'name'          => 'required|string|max:100',
            'slug'          => ['required', 'alpha_dash', 'max:60', Rule::unique('plans', 'slug')->ignore($plan?->id)],
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly'  => 'required|numeric|min:0',
            'trial_days'    => 'required|integer|min:0|max:90',
            'is_active'     => 'boolean',
            'sort_order'    => 'nullable|integer|min:0',
            'limits'        => 'nullable|array',
        ];
        foreach (self::NUMBER_LIMITS as $key) {
            $rules["limits.$key"] = 'nullable|integer|min:0';                // null / empty = unlimited
        }
        foreach (self::FEATURE_LIMITS as $key) {
            $rules["limits.$key"] = 'nullable|boolean';
        }

        $data = $request->validate($rules);

        // Keep only known limit keys; normalise types
        $limits = [];
        foreach (self::NUMBER_LIMITS as $key) {
            $value = $data['limits'][$key] ?? null;
            $limits[$key] = ($value === null || $value === '') ? null : (int) $value;
        }
        foreach (self::FEATURE_LIMITS as $key) {
            $limits[$key] = (bool) ($data['limits'][$key] ?? false);
        }
        $data['limits'] = $limits;

        return $data;
    }
}
