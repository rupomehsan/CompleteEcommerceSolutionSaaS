<?php
namespace Modules\Management\AccountManagement\AccountGroup\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\AccountGroup\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\AccountGroup\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $accountTypeIds = \Modules\Management\AccountManagement\AccountType\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'account_type_id' => !empty($accountTypeIds) ? $accountTypeIds[array_rand($accountTypeIds)] : null,
                'name' => $faker->text(255),
                'code' => $faker->text(100),
                'note' => $faker->paragraph,
            ]);
        }
    }
}