<?php
namespace Modules\Management\WebsiteManagement\SideBanner\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\WebsiteManagement\SideBanner\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\WebsiteManagement\SideBanner\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'title' => $faker->text(255),
                'banner_img' => $faker->text(255),
                'banner_link' => $faker->word,
                'button_title' => $faker->text(100),
                'button_url' => $faker->word,
            ]);
        }
    }
}