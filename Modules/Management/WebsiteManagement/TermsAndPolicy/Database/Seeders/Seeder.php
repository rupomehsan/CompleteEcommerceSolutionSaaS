<?php
namespace Modules\Management\WebsiteManagement\TermsAndPolicy\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\WebsiteManagement\TermsAndPolicy\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\WebsiteManagement\TermsAndPolicy\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'terms' => $faker->paragraph,
                'terms_bg' => $faker->text(255),
                'privacy_policy' => $faker->paragraph,
                'privacy_policy_bg' => $faker->text(255),
                'shipping_policy' => $faker->paragraph,
                'shipping_policy_bg' => $faker->text(255),
                'return_policy' => $faker->paragraph,
                'return_policy_bg' => $faker->text(255),
            ]);
        }
    }
}