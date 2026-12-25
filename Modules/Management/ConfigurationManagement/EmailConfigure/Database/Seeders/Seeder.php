<?php
namespace Modules\Management\ConfigurationManagement\EmailConfigure\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ConfigurationManagement\EmailConfigure\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ConfigurationManagement\EmailConfigure\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'host' => $faker->text(255),
                'port' => $faker->randomNumber(5),
                'email' => $faker->word,
                'password' => $faker->word,
                'mail_from_name' => $faker->text(255),
                'mail_from_email' => $faker->word,
                'encryption' => $faker->randomElement(array (
  0 => 'none',
  1 => 'tls',
  2 => 'ssl',
)),
            ]);
        }
    }
}