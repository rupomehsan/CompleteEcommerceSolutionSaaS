<?php
namespace Modules\Management\MlmManagement\PassiveIncomeContent\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\MlmManagement\PassiveIncomeContent\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\MlmManagement\PassiveIncomeContent\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'header_title' => $faker->text(255),
                'header_subtitle' => $faker->text(255),
                'intro_text' => $faker->paragraph,
                'what_is_title' => $faker->text(255),
                'what_is_text' => $faker->paragraph,
                'how_title' => $faker->text(255),
                'how_text' => $faker->paragraph,
                'seller_code_title' => $faker->text(255),
                'seller_code_text' => $faker->paragraph,
                'why_title' => $faker->text(255),
                'why_text' => $faker->paragraph,
                'commission_title' => $faker->text(255),
                'commission_table_html' => $faker->paragraph,
                'conclusion_text' => $faker->paragraph,
                'terms_title' => $faker->text(255),
                'terms_html' => $faker->paragraph,
            ]);
        }
    }
}