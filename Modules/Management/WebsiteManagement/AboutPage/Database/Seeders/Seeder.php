<?php
namespace Modules\Management\WebsiteManagement\AboutPage\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\WebsiteManagement\AboutPage\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\WebsiteManagement\AboutPage\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'section_title' => $faker->text(255),
                'section_sub_title' => $faker->text(255),
                'banner_bg' => $faker->text(255),
                'image' => $faker->text(255),
                'section_description' => $faker->paragraph,
                'btn_icon_class' => $faker->text(100),
                'btn_text' => $faker->text(100),
                'btn_link' => $faker->word,
            ]);
        }
    }
}