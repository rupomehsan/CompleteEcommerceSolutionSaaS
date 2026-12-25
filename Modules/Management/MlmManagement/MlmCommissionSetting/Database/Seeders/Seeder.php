<?php
namespace Modules\Management\MlmManagement\MlmCommissionSetting\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\MlmManagement\MlmCommissionSetting\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\MlmManagement\MlmCommissionSetting\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'level_1_percentage' => $faker->randomFloat(2, 0, 1000),
                'level_2_percentage' => $faker->randomFloat(2, 0, 1000),
                'level_3_percentage' => $faker->randomFloat(2, 0, 1000),
                'minimum_withdrawal' => $faker->randomFloat(2, 0, 1000),
            ]);
        }
    }
}