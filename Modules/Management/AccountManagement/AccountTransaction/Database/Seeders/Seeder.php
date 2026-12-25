<?php
namespace Modules\Management\AccountManagement\AccountTransaction\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\AccountTransaction\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\AccountTransaction\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'voucher_no' => $faker->text(30),
                'voucher_int_no' => $faker->randomNumber(5),
                'auto_voucher' => $faker->boolean,
                'amount' => $faker->randomFloat(2, 0, 1000),
                'comments' => $faker->text(200),
                'trans_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'trans_type' => $faker->randomElement(array (
  0 => 'payment',
  1 => 'receive',
  2 => 'journal_voucher',
)),
                'valid' => $faker->boolean,
            ]);
        }
    }
}