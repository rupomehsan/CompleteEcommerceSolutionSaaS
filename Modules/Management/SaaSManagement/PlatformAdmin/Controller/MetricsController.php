<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/** Platform admin dashboard numbers. Runs in central mode (all shops). */
class MetricsController extends BaseController
{
    public function index()
    {
        $statusCounts = Tenant::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');

        // MRR: what active subscriptions bring in per month
        $mrr = Subscription::with('plan')->where('status', 'active')->get()
            ->sum(fn ($s) => $s->billing_cycle === 'yearly' ? ((float) $s->plan?->price_yearly) / 12 : (float) $s->plan?->price_monthly);

        // Trial → paid: of shops older than one trial, how many ever paid
        $trialDays = (int) config('tenancy.trial_days');
        $matured   = Tenant::where('created_at', '<', now()->subDays($trialDays))->pluck('id');
        $paidIds   = Invoice::where('status', 'paid')->whereIn('tenant_id', $matured)->distinct()->pluck('tenant_id');
        $conversion = $matured->count() ? round($paidIds->count() * 100 / $matured->count(), 1) : null;

        // Churn (30 days): cancelled ÷ (paying now + cancelled)
        $cancelled30 = Tenant::where('status', 'cancelled')->get()
            ->filter(fn ($t) => !empty($t->meta['cancelled_at']) && now()->parse($t->meta['cancelled_at'])->gte(now()->subDays(30)))
            ->count();
        $paying = (int) ($statusCounts['active'] ?? 0) + (int) ($statusCounts['past_due'] ?? 0);
        $churn  = ($paying + $cancelled30) ? round($cancelled30 * 100 / ($paying + $cancelled30), 1) : null;

        // Last 12 months: signups and collected revenue
        $months = collect(range(11, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $signups = Tenant::where('created_at', '>=', $months->first())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') m, count(*) c")->groupBy('m')->pluck('c', 'm');
        $revenue = Invoice::where('status', 'paid')->where('paid_at', '>=', $months->first())
            ->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') m, sum(amount) s")->groupBy('m')->pluck('s', 'm');

        return entityResponse([
            'shops'               => [
                'total'     => (int) $statusCounts->sum(),
                'pending'   => (int) ($statusCounts['pending'] ?? 0),
                'trialing'  => (int) ($statusCounts['trialing'] ?? 0),
                'active'    => (int) ($statusCounts['active'] ?? 0),
                'past_due'  => (int) ($statusCounts['past_due'] ?? 0),
                'suspended' => (int) ($statusCounts['suspended'] ?? 0),
                'cancelled' => (int) ($statusCounts['cancelled'] ?? 0),
            ],
            'mrr'                 => round($mrr, 2),
            'revenue_this_month'  => (float) Invoice::where('status', 'paid')->where('paid_at', '>=', now()->startOfMonth())->sum('amount'),
            'payments_to_review'  => Invoice::where('status', 'unpaid')->whereNotNull('submitted_at')->count(),
            'signups_30d'         => Tenant::where('created_at', '>=', now()->subDays(30))->count(),
            'trial_conversion'    => $conversion,
            'churn_30d'           => $churn,
            'orders_30d'          => Order::where('created_at', '>=', now()->subDays(30))->count(),   // all shops
            'chart'               => $months->map(fn ($m) => [
                'month'   => $m->format('Y-m'),
                'signups' => (int) ($signups[$m->format('Y-m')] ?? 0),
                'revenue' => (float) ($revenue[$m->format('Y-m')] ?? 0),
            ])->values(),
        ]);
    }

    public function auditLogs(Request $request)
    {
        return entityResponse(
            Audit::with(['admin:id,name', 'tenant:id,name,slug'])
                ->when($request->input('tenant_id'), fn ($q, $t) => $q->where('tenant_id', $t))
                ->when($request->input('search'), fn ($q, $s) => $q->where(fn ($q) => $q
                    ->where('action', 'like', "%{$s}%")
                    ->orWhereHas('tenant', fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('slug', 'like', "%{$s}%"))))
                ->latest('id')
                ->paginate(min(100, max(1, (int) $request->input('limit', 10))))
        );
    }
}
