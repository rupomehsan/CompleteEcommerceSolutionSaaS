<?php

namespace App\Console\Commands\Saas;

use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;

class SendTrialReminders extends SaasCommand
{
    protected $signature = 'saas:send-trial-reminders';
    protected $description = 'E-mail shops whose free trial ends in 3 days or 1 day';

    public function handle(): int
    {
        $sent = 0;

        foreach ([3, 1] as $days) {
            Subscription::with('tenant')
                ->where('status', 'trialing')
                ->whereDate('current_period_end', now()->addDays($days)->toDateString())
                ->each(function (Subscription $sub) use ($days, &$sent) {
                    $tenant = $sub->tenant;
                    $meta   = $tenant->meta ?? [];
                    $key    = "trial-{$days}d";
                    if (in_array($key, $meta['reminders'] ?? [], true)) {
                        return;
                    }

                    $this->notify($tenant, "ফ্রি ট্রায়ালের আর {$days} দিন বাকি",
                        "{$tenant->name}: ট্রায়াল শেষ হলে শপ সাময়িকভাবে বন্ধ হয়ে যাবে। চালু রাখতে প্ল্যান বেছে পেমেন্ট করুন।");

                    $meta['reminders'] = array_merge($meta['reminders'] ?? [], [$key]);
                    $tenant->update(['meta' => $meta]);
                    $sent++;
                });
        }

        $this->info("Trial reminders sent: {$sent}");

        return self::SUCCESS;
    }
}
