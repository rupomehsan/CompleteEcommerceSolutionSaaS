<?php
namespace Modules\Management\InventoryManagement\ProductSupplier\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\InventoryManagement\ProductSupplier\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\InventoryManagement\ProductSupplier\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();


        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'name' => $faker->text(255),
                'supplier_type' => $faker->text(100),
                'address' => $faker->paragraph,
                'image' => $faker->text(255),
            ]);
        }
    }
}