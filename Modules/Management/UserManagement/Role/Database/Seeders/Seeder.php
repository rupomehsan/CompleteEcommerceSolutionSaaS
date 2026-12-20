<?php

namespace Modules\Management\UserManagement\Role\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="\Modules\Management\UserManagement\Role\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\UserManagement\Role\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();


        self::$model::create([
            'name' => "super_admin",
            'serial_no' => 1,
        ]);
        self::$model::create([
            'name' => "admin",
            'serial_no' => 2,
        ]);
        $demoRole = self::$model::create([
            'name' => "demo",
            'serial_no' => 3,
        ]);

        // Read-only demo role: every view/details permission, never create/edit/delete.
        // Permissions are global (PermissionSeeder runs first, once).
        $demoRole->permissions()->sync(
            \Modules\Management\UserManagement\Role\Database\Models\Permission::query()
                ->where(fn ($q) => $q->where('slug', 'like', '%-view')
                    ->orWhere('slug', 'like', '%-details')
                    ->orWhere('slug', 'dashboard-view'))
                ->pluck('id')
        );
    }
}
