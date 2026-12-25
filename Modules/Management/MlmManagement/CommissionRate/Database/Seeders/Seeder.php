<?php
namespace Modules\Management\MlmManagement\CommissionRate\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\MlmManagement\CommissionRate\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\MlmManagement\CommissionRate\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'min_price' => $faker->randomFloat(2, 0, 1000),
                'max_price' => $faker->randomFloat(2, 0, 1000),
                'level_1_commission' => $faker->randomFloat(2, 0, 1000),
                'level_2_commission' => $faker->randomFloat(2, 0, 1000),
                'level_3_commission' => $faker->randomFloat(2, 0, 1000),
                'level_4_commission' => $faker->randomFloat(2, 0, 1000),
                'sort_order' => $faker->randomNumber(5),
            ]);
        }
    }
}