<?php
namespace Modules\Management\ConfigurationManagement\PaymentGateway\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ConfigurationManagement\PaymentGateway\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ConfigurationManagement\PaymentGateway\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'provider_name' => $faker->text(255),
                'api_key' => $faker->text(255),
                'secret_key' => $faker->text(255),
                'username' => $faker->text(255),
                'password' => $faker->word,
                'mode' => $faker->randomElement(array (
  0 => 'live',
  1 => 'sandbox',
)),
            ]);
        }
    }
}