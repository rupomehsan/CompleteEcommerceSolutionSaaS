<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\Model as PlatformAdmin;

/**
 * Global seeder: the first platform administrator.
 *
 * Local: platform@admin.com with the demo password. Anywhere else the account comes
 * from PLATFORM_ADMIN_EMAIL and PLATFORM_ADMIN_PASSWORD; without them none is made,
 * so a live platform never has a login that is written in the source code.
 */
class Seeder extends SeederClass
{
    public function run(): void
    {
        $local    = app()->environment('local', 'testing');
        $email    = config('tenancy.platform_admin.email') ?: ($local ? 'platform@admin.com' : null);
        $password = config('tenancy.platform_admin.password') ?: ($local ? '@12345678' : null);

        if (!$email || !$password) {
            $this->command?->warn('No platform admin created: set PLATFORM_ADMIN_EMAIL and PLATFORM_ADMIN_PASSWORD in .env, then seed again.');

            return;
        }

        PlatformAdmin::firstOrCreate(
            ['email' => $email],
            ['name' => 'Platform Admin', 'password' => $password]   // hashed by the model cast
        );
    }
}
