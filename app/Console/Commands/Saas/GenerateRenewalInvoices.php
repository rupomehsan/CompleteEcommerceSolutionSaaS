<?php

namespace App\Console\Commands\Saas;

use App\Tenancy\Billing;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;

class GenerateRenewalInvoices extends SaasCommand
{
    protected $signature = 'saas:generate-renewal-invoices {--days=3 : Invoice this many days before the period ends}';
    protected $description = 'Create the next unpaid invoice for subscriptions ending soon (never twice)';

    public function handle(): int
    {
        $created = 0;

        Subscription::with(['tenant', 'plan', 'nextPlan'])
            ->whereIn('status', ['trialing', 'active', 'past_due'])
            ->whereNull('cancel_at')
            ->where('current_period_end', '<=', now()->addDays((int) $this->option('days')))
            ->whereDoesntHave('invoices', fn ($q) => $q->where('status', 'unpaid')->where('kind', Invoice::RENEWAL))
            ->each(function (Subscription $sub) use (&$created) {
                $invoice = Billing::issueInvoice($sub);
                $created++;

                $this->notify($sub->tenant, "নতুন ইনভয়েস: {$invoice->invoice_number}",
                    "{$sub->tenant->name}: ৳{$invoice->amount} পরিশোধের শেষ তারিখ {$invoice->due_date->format('d M Y')}।");
            });

        $this->info("Invoices created: {$created}");

        return self::SUCCESS;
    }
}
