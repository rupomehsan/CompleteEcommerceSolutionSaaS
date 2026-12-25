<?php
namespace Modules\Management\AccountManagement\ExpenseCategory\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\ExpenseCategory\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\ExpenseCategory\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'category_name' => $faker->text(100),
                'category_code' => $faker->text(100),
                'description' => $faker->paragraph,
            ]);
        }
    }
}