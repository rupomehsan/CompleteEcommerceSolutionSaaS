<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\Mail\SaasNoticeMail;

/**
 * Tells a merchant (once per month and limit) that the plan limit was hit.
 * Runs in the shop it was dispatched from (tenant-aware queue).
 */
class NotifyPlanLimitReached implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public function __construct(public string $limit)
    {
    }

    public function handle(): void
    {
        $tenant = tenant();
        if (!$tenant) {
            return;
        }

        $key  = $this->limit . ':' . now()->format('Y-m');
        $meta = $tenant->meta ?? [];
        if (in_array($key, $meta['limit_notices'] ?? [], true)) {
            return;                                           // already told this month
        }

        $meta['limit_notices'] = array_slice(array_merge($meta['limit_notices'] ?? [], [$key]), -24);
        $tenant->update(['meta' => $meta]);

        Log::info('Plan limit reached', ['limit' => $this->limit]);

        try {
            Mail::to($tenant->owner_email)->send(new SaasNoticeMail(
                'আপনার প্ল্যানের মাসিক সীমা শেষ',
                "{$tenant->name}: এই মাসের অর্ডার সীমা পূর্ণ হয়েছে। নতুন অর্ডার নেওয়া চলছে, তবে বড় প্ল্যানে আপগ্রেড করুন।",
                tenant_url($tenant, '/admin#/billing'),
                'আপগ্রেড করুন'
            ));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
