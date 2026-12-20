<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\Model as PlatformAdmin;

/**
 * Global seeder: the first platform administrator (local/dev credentials).
 * Change the password before going live.
 */
class Seeder extends SeederClass
{
    public function run(): void
    {
        PlatformAdmin::firstOrCreate(
            ['email' => 'platform@admin.com'],
            ['name' => 'Platform Admin', 'password' => '@12345678']   // hashed by the model cast
        );
    }
}
