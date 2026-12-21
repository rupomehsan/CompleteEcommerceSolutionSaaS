<?php

namespace App\Console\Commands\Saas;

use App\Tenancy\ChangePlan;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;

class ApplyPlanChanges extends SaasCommand
{
    protected $signature = 'saas:apply-plan-changes';
    protected $description = 'Move shops to the smaller plan they chose, once the paid period is over';

    public function handle(): int
    {
        $changed = 0;

        Subscription::with('tenant')->whereNotNull('next_plan_id')->where('plan_changes_at', '<=', now())
            ->each(function (Subscription $sub) use (&$changed) {
                $plan = Plan::find($sub->next_plan_id);
                if (!$plan || !$sub->tenant) {
                    return;
                }

                ChangePlan::apply($sub, $plan, 'schedule');
                $changed++;

                $this->notify($sub->tenant, "আপনার প্ল্যান এখন {$plan->name}",
                    'আগের কোনো ডাটা মুছে যায়নি। বড় প্ল্যানে ফিরলে সব আগের মতো পাবেন।');
            });

        $this->info("Plans changed: {$changed}");

        return self::SUCCESS;
    }
}
