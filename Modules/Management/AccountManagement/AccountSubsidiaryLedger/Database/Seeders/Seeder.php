<?php
namespace Modules\Management\AccountManagement\AccountSubsidiaryLedger\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\AccountSubsidiaryLedger\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\AccountSubsidiaryLedger\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $accountTypeIds = \Modules\Management\AccountManagement\AccountType\Database\Models\Model::pluck('id')->toArray();
                $groupIds = \Modules\Management\AccountManagement\AccountGroup\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'account_type_id' => !empty($accountTypeIds) ? $accountTypeIds[array_rand($accountTypeIds)] : null,
                'group_id' => !empty($groupIds) ? $groupIds[array_rand($groupIds)] : null,
                'name' => $faker->text(255),
                'ledger_code' => $faker->text(100),
            ]);
        }
    }
}