<?php
namespace Modules\Management\InventoryManagement\ProductStock\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\InventoryManagement\ProductStock\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\InventoryManagement\ProductStock\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $productIds = \Modules\Management\ProductManagement\Product\Database\Models\Model::pluck('id')->toArray();
                $productWarehouseIds = \Modules\Management\InventoryManagement\ProductWarehouse\Database\Models\Model::pluck('id')->toArray();
                $productWarehouseRoomIds = \Modules\Management\InventoryManagement\ProductWarehouseRoom\Database\Models\Model::pluck('id')->toArray();
                $productWarehouseRoomCartonIds = \Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Database\Models\Model::pluck('id')->toArray();
                $productSupplierIds = \Modules\Management\InventoryManagement\ProductSupplier\Database\Models\Model::pluck('id')->toArray();
                $productPurchaseOrderIds = \Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'product_id' => !empty($productIds) ? $productIds[array_rand($productIds)] : null,
                'product_warehouse_id' => !empty($productWarehouseIds) ? $productWarehouseIds[array_rand($productWarehouseIds)] : null,
                'product_warehouse_room_id' => !empty($productWarehouseRoomIds) ? $productWarehouseRoomIds[array_rand($productWarehouseRoomIds)] : null,
                'product_warehouse_room_carton_id' => !empty($productWarehouseRoomCartonIds) ? $productWarehouseRoomCartonIds[array_rand($productWarehouseRoomCartonIds)] : null,
                'product_supplier_id' => !empty($productSupplierIds) ? $productSupplierIds[array_rand($productSupplierIds)] : null,
                'product_purchase_order_id' => !empty($productPurchaseOrderIds) ? $productPurchaseOrderIds[array_rand($productPurchaseOrderIds)] : null,
                'date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'qty' => $faker->randomNumber(5),
                'purchase_price' => $faker->randomFloat(2, 0, 1000),
            ]);
        }
    }
}