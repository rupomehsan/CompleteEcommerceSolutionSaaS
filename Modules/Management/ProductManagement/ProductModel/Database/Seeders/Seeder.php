<?php
namespace Modules\Management\ProductManagement\ProductModel\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ProductManagement\ProductModel\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ProductManagement\ProductModel\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $brandIds = \Modules\Management\ProductManagement\Brand\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'brand_id' => !empty($brandIds) ? $brandIds[array_rand($brandIds)] : null,
                'name' => $faker->text(255),
                'code' => $faker->text(100),
            ]);
        }
    }
}