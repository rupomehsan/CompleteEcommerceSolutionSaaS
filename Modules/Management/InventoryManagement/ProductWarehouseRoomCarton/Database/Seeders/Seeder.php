<?php
namespace Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $productWarehouseIds = \Modules\Management\InventoryManagement\ProductWarehouse\Database\Models\Model::pluck('id')->toArray();
                $productWarehouseRoomIds = \Modules\Management\InventoryManagement\ProductWarehouseRoom\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'product_warehouse_id' => !empty($productWarehouseIds) ? $productWarehouseIds[array_rand($productWarehouseIds)] : null,
                'product_warehouse_room_id' => !empty($productWarehouseRoomIds) ? $productWarehouseRoomIds[array_rand($productWarehouseRoomIds)] : null,
                'title' => $faker->text(255),
                'code' => $faker->text(100),
                'description' => $faker->paragraph,
            ]);
        }
    }
}