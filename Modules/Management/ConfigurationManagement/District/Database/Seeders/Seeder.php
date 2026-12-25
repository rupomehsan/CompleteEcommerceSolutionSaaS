<?php
namespace Modules\Management\ConfigurationManagement\District\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ConfigurationManagement\District\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ConfigurationManagement\District\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $divisionIds = \Modules\Management\ConfigurationManagement\Division\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'division_id' => !empty($divisionIds) ? $divisionIds[array_rand($divisionIds)] : null,
                'name' => $faker->text(50),
                'bn_name' => $faker->text(50),
                'lat' => $faker->text(20),
                'lon' => $faker->text(20),
                'url' => $faker->word,
                'delivery_charge' => $faker->randomFloat(2, 0, 1000),
            ]);
        }
    }
}