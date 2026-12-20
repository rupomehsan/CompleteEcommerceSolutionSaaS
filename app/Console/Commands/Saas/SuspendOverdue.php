<?php

namespace App\Console\Commands\Saas;

use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;

class SuspendOverdue extends SaasCommand
{
    protected $signature = 'saas:suspend-overdue';
    protected $description = 'Suspend shops whose grace period or free trial ended without payment';

    public function handle(): int
    {
        $grace     = (int) config('tenancy.grace_days');
        $suspended = 0;

        Subscription::with('tenant')
            ->where(function ($q) use ($grace) {
                $q->where(fn ($q) => $q->where('status', 'past_due')->where('current_period_end', '<', now()->subDays($grace)))
                  ->orWhere(fn ($q) => $q->where('status', 'trialing')->where('current_period_end', '<', now()));
            })
            ->whereNull('cancel_at')
            ->each(function (Subscription $sub) use (&$suspended) {
                $this->setStatus($sub, 'suspended', ['suspended_at' => now()]);
                $suspended++;

                $this->notify($sub->tenant, 'শপ সাময়িকভাবে বন্ধ হয়েছে',
                    "{$sub->tenant->name}: পেমেন্ট না হওয়ায় শপ বন্ধ আছে। পেমেন্ট করলেই আবার চালু হবে, আপনার সব ডাটা নিরাপদ আছে।");
            });

        $this->info("Suspended: {$suspended}");

        return self::SUCCESS;
    }
}
