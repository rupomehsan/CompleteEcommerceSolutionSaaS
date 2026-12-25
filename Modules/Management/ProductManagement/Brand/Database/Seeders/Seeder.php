<?php
namespace Modules\Management\ProductManagement\Brand\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ProductManagement\Brand\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ProductManagement\Brand\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'name' => $faker->text(255),
                'logo' => $faker->text(255),
                'banner' => $faker->text(255),
                'categories' => [$faker->word, $faker->word],
                'subcategories' => [$faker->word, $faker->word],
                'childcategories' => [$faker->word, $faker->word],
                'featured' => $faker->boolean,
                'serial' => $faker->randomNumber(5),
            ]);
        }
    }
}