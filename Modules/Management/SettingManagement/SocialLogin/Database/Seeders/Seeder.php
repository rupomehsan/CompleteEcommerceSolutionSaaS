<?php
namespace Modules\Management\SettingManagement\SocialLogin\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\SettingManagement\SocialLogin\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\SettingManagement\SocialLogin\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'fb_login_status' => $faker->boolean,
                'fb_app_id' => $faker->text(255),
                'fb_app_secret' => $faker->text(255),
                'fb_redirect_url' => $faker->word,
                'gmail_login_status' => $faker->boolean,
                'gmail_client_id' => $faker->text(255),
                'gmail_secret_id' => $faker->text(255),
                'gmail_redirect_url' => $faker->word,
            ]);
        }
    }
}