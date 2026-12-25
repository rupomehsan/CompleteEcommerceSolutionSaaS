<?php
namespace Modules\Management\WebsiteManagement\CustomPage\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\WebsiteManagement\CustomPage\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\WebsiteManagement\CustomPage\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'page_title' => $faker->text(255),
                'image' => $faker->text(255),
                'description' => $faker->paragraph,
                'meta_title' => $faker->text(255),
                'meta_keyword' => $faker->text(255),
                'meta_description' => $faker->paragraph,
            ]);
        }
    }
}