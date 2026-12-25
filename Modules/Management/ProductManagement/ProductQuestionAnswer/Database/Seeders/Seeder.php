<?php
namespace Modules\Management\ProductManagement\ProductQuestionAnswer\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ProductManagement\ProductQuestionAnswer\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ProductManagement\ProductQuestionAnswer\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $productIds = \Modules\Management\ProductManagement\Product\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'product_id' => !empty($productIds) ? $productIds[array_rand($productIds)] : null,
                'full_name' => $faker->text(255),
                'email' => $faker->word,
                'question' => $faker->paragraph,
                'answer' => $faker->paragraph,
            ]);
        }
    }
}