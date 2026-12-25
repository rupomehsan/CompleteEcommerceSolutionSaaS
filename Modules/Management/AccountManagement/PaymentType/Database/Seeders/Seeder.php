<?php
namespace Modules\Management\AccountManagement\PaymentType\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\PaymentType\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\PaymentType\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'payment_type' => $faker->text(100),
                'payment' => $faker->randomFloat(2, 0, 1000),
            ]);
        }
    }
}