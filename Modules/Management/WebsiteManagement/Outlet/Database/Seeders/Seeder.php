<?php
namespace Modules\Management\WebsiteManagement\Outlet\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\WebsiteManagement\Outlet\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\WebsiteManagement\Outlet\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'title' => $faker->text(255),
                'image' => $faker->text(255),
                'address' => $faker->text(255),
                'description' => $faker->paragraph,
                'opening' => $faker->text(255),
                'contact_number_1' => $faker->text(60),
                'contact_number_2' => $faker->text(60),
                'contact_number_3' => $faker->text(60),
                'map' => $faker->paragraph,
                'video_link' => $faker->word,
            ]);
        }
    }
}