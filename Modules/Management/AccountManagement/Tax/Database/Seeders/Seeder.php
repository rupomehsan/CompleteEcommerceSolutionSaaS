<?php
namespace Modules\Management\AccountManagement\Tax\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\Tax\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\Tax\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'tax_name' => $faker->text(100),
                'tax' => $faker->randomFloat(2, 0, 1000),
                'group_bit' => $faker->boolean,
                'subtax_ids' => [$faker->word, $faker->word],
            ]);
        }
    }
}