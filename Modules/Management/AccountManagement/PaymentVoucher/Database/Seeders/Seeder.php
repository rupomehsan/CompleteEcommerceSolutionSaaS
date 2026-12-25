<?php
namespace Modules\Management\AccountManagement\PaymentVoucher\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\PaymentVoucher\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\PaymentVoucher\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'voucher_no' => $faker->text(100),
                'payment_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'total_amount' => $faker->randomFloat(2, 0, 1000),
                'paid_amount' => $faker->randomFloat(2, 0, 1000),
                'general_ledger_id' => $faker->randomNumber(8),
                'subsidiary_ledger_id' => $faker->text(255),
                'payment_by' => $faker->text(255),
                'remarks' => $faker->paragraph,
                'note' => $faker->paragraph,
            ]);
        }
    }
}