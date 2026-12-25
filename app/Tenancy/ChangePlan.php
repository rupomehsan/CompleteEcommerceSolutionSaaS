<?php

namespace App\Tenancy;

use App\Http\Middleware\IdentifyTenant;
use App\Jobs\FillPackageContent;
use Illuminate\Support\Facades\DB;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\UserManagement\User\Database\Models\Model as User;

/**
 * Moving a shop to another plan. No data is copied or deleted: only the plan
 * changes, and closed modules keep their rows for the day the shop returns.
 * A shop may always move, also to a plan smaller than what it already has:
 * nothing is deleted, only adding more is refused until it is under the limit.
 *
 *   During the trial   → at once, nothing to pay yet
 *   Upgrade            → an invoice for the difference over the remaining days;
 *                        the plan changes the moment it is paid
 *   Downgrade          → when the paid period ends (saas:apply-plan-changes)
 */
class ChangePlan
{
    public const NOW       = 'now';
    public const PAY       = 'pay';
    public const SCHEDULED = 'scheduled';

    /** @return array{result: string, invoice: ?Invoice, at: mixed} */
    public static function request(Subscription $sub, Plan $plan): array
    {
        $current = $sub->plan;

        // Never paid: the trial simply continues on the new plan
        if ($sub->status === 'trialing') {
            self::voidOpenInvoices($sub);
            self::apply($sub, $plan, 'owner');

            return ['result' => self::NOW, 'invoice' => null, 'at' => now()];
        }

        // Nothing left of the paid period: simply renew on the new plan
        if (!$sub->current_period_end?->isFuture()) {
            $sub->update(['next_plan_id' => null, 'plan_changes_at' => null]);

            return ['result' => self::PAY, 'invoice' => Billing::issueInvoice($sub->fresh(), $plan), 'at' => null];
        }

        if (self::isUpgrade($current, $plan, $sub->billing_cycle)) {
            $invoice = self::upgradeInvoice($sub, $plan);

            if ((float) $invoice->amount <= 0) {
                Billing::markPaid($invoice, 'free');                  // last hours of the period

                return ['result' => self::NOW, 'invoice' => null, 'at' => now()];
            }

            $sub->update(['next_plan_id' => null, 'plan_changes_at' => null]);

            return ['result' => self::PAY, 'invoice' => $invoice, 'at' => null];
        }

        $at = $sub->current_period_end;
        self::voidOpenInvoices($sub);                                  // the renewal must carry the new price
        $sub->update(['next_plan_id' => $plan->id, 'plan_changes_at' => $at]);
        Audit::record(null, 'plan.schedule', $sub->tenant_id, ['from' => $current?->slug, 'to' => $plan->slug, 'at' => $at->toDateTimeString()]);

        return ['result' => self::SCHEDULED, 'invoice' => null, 'at' => $at];
    }

    public static function cancelScheduled(Subscription $sub): void
    {
        if ($sub->next_plan_id) {
            self::voidOpenInvoices($sub);
            $sub->update(['next_plan_id' => null, 'plan_changes_at' => null]);
        }
    }

    public static function isUpgrade(?Plan $from, Plan $to, string $cycle = 'monthly'): bool
    {
        return !$from || Billing::priceFor($to, $cycle) > Billing::priceFor($from, $cycle);
    }

    /** What the rest of the paid period costs extra on the new plan. */
    public static function proratedDifference(Subscription $sub, Plan $plan): float
    {
        $end = $sub->current_period_end;

        // One cycle back from the end, not current_period_start: free days or an
        // early payment can make the running period longer than one cycle.
        $cycleStart = $sub->billing_cycle === 'yearly' ? $end->copy()->subYear() : $end->copy()->subMonth();
        $share      = min(1, now()->diffInMinutes($end) / max(1, $cycleStart->diffInMinutes($end)));
        $difference = Billing::priceFor($plan, $sub->billing_cycle) - Billing::priceFor($sub->plan, $sub->billing_cycle);

        return round(max(0, $difference * $share), 2);
    }

    /** Switch now. Used by a paid upgrade, a due downgrade, the trial and the platform admin. */
    public static function apply(Subscription $sub, Plan $plan, string $by, ?int $adminId = null): void
    {
        $tenant = Tenant::findOrFail($sub->tenant_id);
        $from   = $tenant->plan;

        DB::transaction(function () use ($sub, $plan, $tenant) {
            $sub->update(['plan_id' => $plan->id, 'next_plan_id' => null, 'plan_changes_at' => null]);
            $tenant->update(['plan_id' => $plan->id]);
        });
        $tenant->setRelation('plan', $plan);

        if ($from?->id === $plan->id) {
            return;
        }

        // A custom domain may open or close with the plan; the record stays
        $tenant->domains()->pluck('domain')->push($tenant->primaryDomain())->unique()
            ->each(fn ($host) => IdentifyTenant::forgetHost($host));

        if ($from?->package !== $plan->package) {
            FillPackageContent::dispatch($tenant->id)->afterCommit();
        }

        Audit::record($adminId, 'tenant.change_plan', $tenant->id, ['from' => $from?->slug, 'to' => $plan->slug, 'by' => $by]);
    }

    /**
     * What the shop has above the new plan's limits, as a note for the owner, or
     * null. Never blocks the change. Call inside the shop's context.
     */
    public static function overLimitNote(Plan $plan): ?string
    {
        $checks = [
            'max_products' => [Product::count(), 'প্রোডাক্ট'],
            'max_staff'    => [User::count(), 'ইউজার'],
        ];

        $over = [];
        foreach ($checks as $key => [$used, $label]) {
            $limit = $plan->limit($key);
            if ($limit !== null && $used > (int) $limit) {
                $over[] = "{$label} {$used}টি (সীমা {$limit}টি)";
            }
        }

        return $over
            ? 'আপনার ' . implode(', ', $over) . ' আছে। কিছুই মুছবে না, সব থাকবে; শুধু সীমার নিচে না নামা পর্যন্ত নতুন যোগ করা যাবে না।'
            : null;
    }

    private static function upgradeInvoice(Subscription $sub, Plan $plan): Invoice
    {
        return DB::transaction(function () use ($sub, $plan) {
            $amount = self::proratedDifference($sub, $plan);
            $open   = $sub->invoices()->where('status', 'unpaid')->lockForUpdate()->get();

            // Asked again the same day: keep the invoice (a TrxID may already be on it)
            $same = $open->first(fn ($i) => $i->kind === Invoice::UPGRADE && (int) $i->plan_id === (int) $plan->id
                && ($i->submitted_at || $i->created_at->isToday()));
            if ($same) {
                return $same;
            }
            $open->each->update(['status' => 'void', 'notes' => 'Replaced by a newer invoice']);

            return Invoice::create([
                'tenant_id'       => $sub->tenant_id,
                'subscription_id' => $sub->id,
                'plan_id'         => $plan->id,
                'kind'            => Invoice::UPGRADE,
                'billing_cycle'   => $sub->billing_cycle,
                'invoice_number'  => Billing::nextInvoiceNumber(),
                'amount'          => $amount,
                'currency'        => 'BDT',
                'status'          => 'unpaid',
                'due_date'        => now()->toDateString(),
                'period_start'    => now(),
                'period_end'      => $sub->current_period_end,
            ]);
        });
    }

    private static function voidOpenInvoices(Subscription $sub): void
    {
        $sub->invoices()->where('status', 'unpaid')->whereNull('submitted_at')
            ->update(['status' => 'void', 'notes' => 'Plan change']);
    }
}
