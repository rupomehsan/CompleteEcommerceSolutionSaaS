<?php

namespace App\Jobs;

use App\Tenancy\PackageContent;
use App\Tenancy\TenantManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Modules\Mail\WelcomeMerchantMail;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\SettingValueModel;

/**
 * Seeds a new shop's default content (settings, CMS sections, FAQ, demo
 * product…) and opens its trial. Receives only the tenant id.
 */
class ProvisionTenantContent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 3;

    public function __construct(public int $tenantId)
    {
    }

    public function handle(TenantManager $tenancy): void
    {
        $tenant = Tenant::findOrFail($this->tenantId);

        if ($tenant->status !== 'pending') {
            return;                                   // already provisioned (retry safety)
        }

        PackageContent::provision($tenant);

        $tenancy->runAs($tenant, function () use ($tenant) {
            // Personalise the defaults
            self::setSetting('site_name', $tenant->name);
            self::setSetting('meta_title', $tenant->name);
            if ($tenant->owner_phone) {
                self::setSetting('phone_number', $tenant->owner_phone);
            }
            if ($tenant->owner_email) {
                self::setSetting('email', $tenant->owner_email);
            }
        });

        // A shop the platform owner opened as already paid skips the trial
        $tenant->update(['status' => $tenant->subscription?->status === 'active' ? 'active' : 'trialing']);

        try {
            Mail::to($tenant->owner_email)->send(new WelcomeMerchantMail($tenant));
        } catch (\Throwable $e) {
            report($e);                               // a mail problem must not undo the signup
        }
    }

    public static function setSetting(string $key, ?string $value): void
    {
        $title = SettingTitle::updateOrCreate(['title' => $key], ['title' => $key, 'status' => 'active']);
        SettingValueModel::updateOrCreate(['setting_title_id' => $title->id], ['title' => $key, 'value' => $value]);
    }
}
