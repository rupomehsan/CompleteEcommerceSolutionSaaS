<?php
namespace Modules\Management\ConfigurationManagement\ConfigSetup\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ConfigurationManagement\ConfigSetup\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ConfigurationManagement\ConfigSetup\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'name' => $faker->text(255),
                'icon' => $faker->text(255),
                'code' => $faker->text(100),
                'industry' => $faker->text(255),
            ]);
        }
    }
}