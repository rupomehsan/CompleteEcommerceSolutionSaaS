<?php
namespace Modules\Management\ConfigurationManagement\SmsGateway\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ConfigurationManagement\SmsGateway\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ConfigurationManagement\SmsGateway\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'provider_name' => $faker->text(255),
                'image' => $faker->text(255),
                'api_endpoint' => $faker->word,
                'api_key' => $faker->text(255),
                'secret_key' => $faker->text(255),
                'sender_id' => $faker->text(255),
            ]);
        }
    }
}