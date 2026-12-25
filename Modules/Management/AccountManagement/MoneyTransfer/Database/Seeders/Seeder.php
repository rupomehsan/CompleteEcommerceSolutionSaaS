<?php
namespace Modules\Management\AccountManagement\MoneyTransfer\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\MoneyTransfer\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\MoneyTransfer\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'transfer_code' => $faker->text(100),
                'transfer_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'reference_no' => $faker->text(100),
                'debit_account_id' => $faker->randomNumber(8),
                'credit_account_id' => $faker->randomNumber(8),
                'amount' => $faker->randomFloat(2, 0, 1000),
                'note' => $faker->paragraph,
            ]);
        }
    }
}