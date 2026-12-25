<?php
namespace Modules\Management\CrmManagement\ContactRequest\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CrmManagement\ContactRequest\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CrmManagement\ContactRequest\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'name' => $faker->text(255),
                'email' => $faker->word,
                'phone' => $faker->text(60),
                'company_name' => $faker->text(255),
                'message' => $faker->paragraph,
                'serve_status' => $faker->randomElement(array (
  0 => 'not_served',
  1 => 'served',
)),
            ]);
        }
    }
}