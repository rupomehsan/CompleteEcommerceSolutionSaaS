<?php
namespace Modules\Management\ConfigurationManagement\Union\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ConfigurationManagement\Union\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ConfigurationManagement\Union\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $upazilaIds = \Modules\Management\ConfigurationManagement\Upazila\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'upazila_id' => !empty($upazilaIds) ? $upazilaIds[array_rand($upazilaIds)] : null,
                'name' => $faker->text(50),
                'bn_name' => $faker->text(50),
                'url' => $faker->word,
            ]);
        }
    }
}