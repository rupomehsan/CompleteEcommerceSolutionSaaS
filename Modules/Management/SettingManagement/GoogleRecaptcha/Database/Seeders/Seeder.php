<?php
namespace Modules\Management\SettingManagement\GoogleRecaptcha\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\SettingManagement\GoogleRecaptcha\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\SettingManagement\GoogleRecaptcha\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'captcha_site_key' => $faker->text(255),
                'captcha_secret_key' => $faker->text(255),
            ]);
        }
    }
}