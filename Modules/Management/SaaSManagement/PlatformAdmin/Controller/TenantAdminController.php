<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Http\Middleware\IdentifyTenant;
use App\Tenancy\ChangePlan;
use App\Tenancy\MagicLink;
use Illuminate\Http\Request;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\UserManagement\User\Database\Models\Model as User;

/** Platform admin: manage shops. Every change is written to the audit log. */
class TenantAdminController extends BaseController
{
    public function show(int $id)
    {
        $tenant = Tenant::with(['plan', 'domains', 'subscription.plan', 'subscription.nextPlan'])->findOrFail($id);

        $usage = tenancy()->runAs($tenant, fn () => [
            'products'          => Product::count(),
            'orders_total'      => Order::count(),
            'orders_this_month' => Order::where('created_at', '>=', now()->startOfMonth())->count(),
            'users'             => User::count(),
        ]);

        return entityResponse([
            'tenant'   => $tenant,
            'owner'    => $tenant->owner_user_id ? tenancy()->runAs($tenant, fn () => User::find($tenant->owner_user_id, ['id', 'name', 'email'])) : null,
            'usage'    => $usage,
            'invoices' => Invoice::where('tenant_id', $tenant->id)->latest('id')->limit(20)->get(),
            'audit'    => Audit::with('admin:id,name')->where('tenant_id', $tenant->id)->latest('id')->limit(20)->get(),
            'shop_url' => tenant_url($tenant, '/'),
        ]);
    }

    public function suspend(Request $request, int $id)
    {
        [$tenant, $sub] = $this->load($id);
        $sub?->update(['status' => 'suspended']);
        $tenant->update(['status' => 'suspended', 'suspended_at' => now()]);
        $this->audit($request, 'tenant.suspend', $tenant, $request->only('reason'));

        return messageResponse('শপ সাসপেন্ড করা হয়েছে', $tenant->fresh());
    }

    /** Re-open a shop. Optionally grant extra days on the current period. */
    public function activate(Request $request, int $id)
    {
        $data = $request->validate(['days' => 'nullable|integer|min:1|max:365']);
        [$tenant, $sub] = $this->load($id);

        if ($sub) {
            $end = $sub->current_period_end && $sub->current_period_end->isFuture() ? $sub->current_period_end : now();
            $sub->update([
                'status'             => 'active',
                'current_period_end' => !empty($data['days']) ? $end->copy()->addDays($data['days']) : $sub->current_period_end,
                'cancel_at'          => null,
            ]);
        }
        $tenant->update(['status' => 'active', 'suspended_at' => null]);
        $this->audit($request, 'tenant.activate', $tenant, $data);

        return messageResponse('শপ চালু করা হয়েছে', $tenant->fresh());
    }

    public function extendTrial(Request $request, int $id)
    {
        $data = $request->validate(['days' => 'required|integer|min:1|max:90']);
        [$tenant, $sub] = $this->load($id);

        if (!$sub || !in_array($sub->status, ['trialing', 'suspended'], true) || $sub->invoices()->where('status', 'paid')->exists()) {
            return messageResponse('শুধু ট্রায়ালে থাকা (কখনো পেমেন্ট করেনি এমন) শপের ট্রায়াল বাড়ানো যায়।', [], 422, 'error');
        }

        $from = $sub->current_period_end && $sub->current_period_end->isFuture() ? $sub->current_period_end : now();
        $end  = $from->copy()->addDays($data['days']);

        $sub->update(['status' => 'trialing', 'current_period_end' => $end]);
        $tenant->update(['status' => 'trialing', 'trial_ends_at' => $end, 'suspended_at' => null]);
        $this->audit($request, 'tenant.extend_trial', $tenant, $data);

        return messageResponse('ট্রায়াল বাড়ানো হয়েছে', $tenant->fresh());
    }

    /** Admin override: switch plan without an invoice. */
    public function changePlan(Request $request, int $id)
    {
        $data = $request->validate(['plan_id' => 'required|exists:plans,id', 'billing_cycle' => 'nullable|in:monthly,yearly']);
        [$tenant, $sub] = $this->load($id);

        $plan = Plan::findOrFail($data['plan_id']);

        if (!$sub) {
            $tenant->update(['plan_id' => $plan->id]);
            $this->audit($request, 'tenant.change_plan', $tenant, ['to' => $plan->slug]);
        } else {
            if (isset($data['billing_cycle'])) {
                $sub->update(['billing_cycle' => $data['billing_cycle']]);
            }
            ChangePlan::apply($sub, $plan, 'platform', $request->user('sanctum')->id);
        }

        return messageResponse('প্ল্যান বদলানো হয়েছে', $tenant->fresh('plan'));
    }

    /**
     * One-time link into the shop owner's admin panel (for support).
     * Always on the system address: it works before the customer's own domain does,
     * and it is the same site as the platform, so the browser lets it keep its login
     * inside the platform's frame.
     */
    public function impersonate(Request $request, int $id)
    {
        $tenant = Tenant::findOrFail($id);
        if (!$tenant->owner_user_id) {
            return messageResponse('এই শপের কোনো Owner নেই।', [], 422, 'error');
        }

        $adminId = $request->user('sanctum')->id;
        $url     = MagicLink::url($tenant, $tenant->owner_user_id, '/admin#/dashboard', $adminId);
        $system  = $tenant->slug . '.' . config('tenancy.base_domain');
        $url     = preg_replace('#^(https?://)[^/:]+#', '$1' . $system, $url);
        $this->audit($request, 'impersonate.link', $tenant);

        return messageResponse('লিংক ' . MagicLink::MINUTES . ' মিনিট ও একবারের জন্য কাজ করবে', ['url' => $url]);
    }

    /** @return array{0: Tenant, 1: ?Subscription} */
    private function load(int $id): array
    {
        $tenant = Tenant::findOrFail($id);
        IdentifyTenant::forgetHost($tenant->primaryDomain());

        return [$tenant, Subscription::where('tenant_id', $tenant->id)->latest('id')->first()];
    }

    private function audit(Request $request, string $action, Tenant $tenant, array $payload = []): void
    {
        Audit::record($request->user('sanctum')->id, $action, $tenant->id, $payload);
    }
}
