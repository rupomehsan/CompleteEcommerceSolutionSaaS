<?php

namespace App\Tenancy;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Invoice-based subscription billing.
 *
 *   invoice (unpaid) → merchant pays (manual TrxID now, gateway IPN later)
 *   → markPaid(): period extended, plan switched if the invoice says so,
 *     subscription + shop become active. Idempotent.
 */
class Billing
{
    public static function priceFor(Plan $plan, string $cycle): float
    {
        return (float) ($cycle === 'yearly' ? $plan->price_yearly : $plan->price_monthly);
    }

    public static function addCycle(CarbonInterface $from, string $cycle): CarbonInterface
    {
        return $cycle === 'yearly' ? $from->copy()->addYear() : $from->copy()->addMonth();
    }

    public static function nextInvoiceNumber(): string
    {
        $prefix = 'INV-' . now()->format('Y') . '-';
        $last   = Invoice::where('invoice_number', 'like', $prefix . '%')->lockForUpdate()->max('invoice_number');
        $next   = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    /** The open (unpaid) invoice of a subscription, if any. */
    public static function openInvoice(Subscription $sub): ?Invoice
    {
        return $sub->invoices()->where('status', 'unpaid')->latest('id')->first();
    }

    /**
     * Unpaid invoice for the next period (renewal) or for a plan change.
     * Re-uses an open invoice for the same plan + cycle; voids other open ones.
     */
    public static function issueInvoice(Subscription $sub, ?Plan $plan = null, ?string $cycle = null): Invoice
    {
        // A smaller plan chosen earlier starts with the period this invoice buys
        $plan  = $plan ?? $sub->nextPlan ?? $sub->plan;
        $cycle = $cycle ?? $sub->billing_cycle;

        return DB::transaction(function () use ($sub, $plan, $cycle) {
            $open = $sub->invoices()->where('status', 'unpaid')->lockForUpdate()->get();

            $same = $open->first(fn ($i) => $i->kind === Invoice::RENEWAL && (int) $i->plan_id === (int) $plan->id && $i->billing_cycle === $cycle);
            if ($same) {
                return $same;
            }
            // An upgrade whose TrxID is waiting for review must stay payable
            $open->reject(fn ($i) => $i->kind === Invoice::UPGRADE && $i->submitted_at)
                ->each->update(['status' => 'void', 'notes' => 'Replaced by a newer invoice']);

            $start = $sub->current_period_end && $sub->current_period_end->isFuture() ? $sub->current_period_end : now();

            return Invoice::create([
                'tenant_id'       => $sub->tenant_id,
                'subscription_id' => $sub->id,
                'plan_id'         => $plan->id,
                'billing_cycle'   => $cycle,
                'invoice_number'  => self::nextInvoiceNumber(),
                'amount'          => self::priceFor($plan, $cycle),
                'currency'        => 'BDT',
                'status'          => 'unpaid',
                'due_date'        => $start->toDateString(),
                'period_start'    => $start,
                'period_end'      => self::addCycle($start, $cycle),
            ]);
        });
    }

    /** Merchant says "I paid with bKash, TrxID …". An admin confirms it later. */
    public static function submitManualPayment(Invoice $invoice, array $submission): Invoice
    {
        $invoice->update([
            'payment_submission' => $submission + ['submitted_by_user_id' => auth('api')->id()],
            'submitted_at'       => now(),
        ]);

        return $invoice;
    }

    /**
     * Confirm a payment. Safe to call twice (a duplicate IPN, a double click):
     * the period is extended only once.
     */
    public static function markPaid(Invoice $invoice, string $gateway, ?string $transactionId = null, array $payload = []): Invoice
    {
        return DB::transaction(function () use ($invoice, $gateway, $transactionId, $payload) {
            $invoice = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            if ($invoice->status === 'paid') {
                return $invoice;                                     // idempotent
            }
            if ($invoice->status === 'void') {
                throw new \RuntimeException('A void invoice cannot be paid.');
            }

            $invoice->update([
                'status'          => 'paid',
                'paid_at'         => now(),
                'gateway'         => $gateway,
                'transaction_id'  => $transactionId ?: ($invoice->payment_submission['transaction_id'] ?? null),
                'gateway_payload' => $payload ?: null,
            ]);

            $sub   = Subscription::whereKey($invoice->subscription_id)->lockForUpdate()->firstOrFail();
            $plan  = Plan::find($invoice->plan_id) ?? $sub->plan;

            // An upgrade invoice is only the price difference: the plan changes, the period
            // never grows. Paid late (period over), the shop still has to renew.
            if ($invoice->kind === Invoice::UPGRADE) {
                ChangePlan::apply($sub, $plan, 'invoice ' . $invoice->invoice_number);

                return $invoice->fresh();
            }

            $cycle = $invoice->billing_cycle ?: $sub->billing_cycle;
            // Paying early (during the trial or before renewal) never loses remaining days
            $start = $sub->current_period_end?->isFuture() ? $sub->current_period_end : now();

            // Paid ahead for a smaller plan: it starts when the current period ends
            $waits = (int) $sub->next_plan_id === (int) $plan->id && $sub->plan_changes_at?->isFuture();

            $sub->update([
                'billing_cycle'        => $cycle,
                'status'               => 'active',
                'current_period_start' => $start,
                'current_period_end'   => self::addCycle($start, $cycle),
                'cancel_at'            => null,
            ]);

            Tenant::whereKey($sub->tenant_id)->update([
                'status'       => 'active',
                'suspended_at' => null,
            ]);

            if (!$waits) {
                ChangePlan::apply($sub, $plan, 'invoice ' . $invoice->invoice_number);
            }

            return $invoice->fresh();
        });
    }

    /** Current shop's subscription (central model, so filter by hand). */
    public static function currentSubscription(): ?Subscription
    {
        return tenancy()->id()
            ? Subscription::where('tenant_id', tenancy()->id())->latest('id')->first()
            : null;
    }
}
