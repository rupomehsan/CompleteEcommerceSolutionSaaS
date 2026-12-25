<?php
namespace Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $productWarehouseIds = \Modules\Management\InventoryManagement\ProductWarehouse\Database\Models\Model::pluck('id')->toArray();
                $productWarehouseRoomIds = \Modules\Management\InventoryManagement\ProductWarehouseRoom\Database\Models\Model::pluck('id')->toArray();
                $productWarehouseRoomCartonIds = \Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Database\Models\Model::pluck('id')->toArray();
                $productSupplierIds = \Modules\Management\InventoryManagement\ProductSupplier\Database\Models\Model::pluck('id')->toArray();
                $productPurchaseQuotationIds = \Modules\Management\InventoryManagement\ProductPurchaseQuotation\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'product_warehouse_id' => !empty($productWarehouseIds) ? $productWarehouseIds[array_rand($productWarehouseIds)] : null,
                'product_warehouse_room_id' => !empty($productWarehouseRoomIds) ? $productWarehouseRoomIds[array_rand($productWarehouseRoomIds)] : null,
                'product_warehouse_room_carton_id' => !empty($productWarehouseRoomCartonIds) ? $productWarehouseRoomCartonIds[array_rand($productWarehouseRoomCartonIds)] : null,
                'product_supplier_id' => !empty($productSupplierIds) ? $productSupplierIds[array_rand($productSupplierIds)] : null,
                'product_purchase_quotation_id' => !empty($productPurchaseQuotationIds) ? $productPurchaseQuotationIds[array_rand($productPurchaseQuotationIds)] : null,
                'code' => $faker->text(100),
                'reference' => $faker->text(255),
                'date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'order_status' => $faker->randomElement(array (
  0 => 'pending',
  1 => 'received',
)),
                'payment_status' => $faker->text(50),
                'subtotal' => $faker->randomFloat(2, 0, 1000),
                'discount_type' => $faker->text(50),
                'discount_amount' => $faker->randomFloat(2, 0, 1000),
                'calculated_discount_amount' => $faker->randomFloat(2, 0, 1000),
                'other_charge_type' => $faker->text(100),
                'other_charge_percentage' => $faker->randomFloat(2, 0, 1000),
                'other_charge_amount' => $faker->randomFloat(2, 0, 1000),
                'round_off' => $faker->randomFloat(2, 0, 1000),
                'total' => $faker->randomFloat(2, 0, 1000),
                'note' => $faker->paragraph,
            ]);
        }
    }
}