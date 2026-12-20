<?php

namespace App\Console\Commands\Saas;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Modules\Mail\SaasNoticeMail;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/** Shared helpers for the billing scheduler commands. */
abstract class SaasCommand extends Command
{
    protected function notify(Tenant $tenant, string $heading, string $body, string $path = '/admin#/billing', string $action = 'বিলিং পেজ খুলুন'): void
    {
        if (!$tenant->owner_email) {
            return;
        }

        try {
            Mail::to($tenant->owner_email)->send(new SaasNoticeMail($heading, $body, tenant_url($tenant, $path), $action));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Move a subscription and its shop to a new status together. */
    protected function setStatus(Subscription $sub, string $status, array $tenantExtra = []): void
    {
        $sub->update(['status' => $status]);
        $sub->tenant?->update(['status' => $status] + $tenantExtra);
    }
}
