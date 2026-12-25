<?php
namespace Modules\Management\WebsiteManagement\PromotionalBanner\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\WebsiteManagement\PromotionalBanner\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\WebsiteManagement\PromotionalBanner\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'title' => $faker->text(255),
                'heading' => $faker->text(255),
                'icon' => $faker->text(255),
                'heading_color' => $faker->word,
                'title_color' => $faker->word,
                'description' => $faker->text(255),
                'description_color' => $faker->word,
                'url' => $faker->word,
                'btn_text' => $faker->text(100),
                'btn_text_color' => $faker->word,
                'btn_bg_color' => $faker->word,
                'background_color' => $faker->word,
                'background_image' => $faker->text(255),
                'product_image' => $faker->text(255),
                'video_url' => $faker->word,
                'started_at' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'end_at' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'time_bg_color' => $faker->word,
                'time_font_color' => $faker->word,
            ]);
        }
    }
}