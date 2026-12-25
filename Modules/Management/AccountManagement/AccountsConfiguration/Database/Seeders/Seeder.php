<?php
namespace Modules\Management\AccountManagement\AccountsConfiguration\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\AccountsConfiguration\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\AccountsConfiguration\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'account_name' => $faker->text(255),
                'account_type' => $faker->randomElement(array (
  0 => 'control_group',
  1 => 'subsidiary_ledger',
  2 => 'general_ledger',
)),
                'account_code' => $faker->text(20),
                'description' => $faker->paragraph,
                'sort_order' => $faker->randomNumber(5),
            ]);
        }
    }
}