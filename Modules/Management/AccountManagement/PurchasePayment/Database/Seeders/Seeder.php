<?php
namespace Modules\Management\AccountManagement\PurchasePayment\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\PurchasePayment\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\PurchasePayment\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $purchaseIds = \Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Models\Model::pluck('id')->toArray();
                $supplierIds = \Modules\Management\InventoryManagement\ProductSupplier\Database\Models\Model::pluck('id')->toArray();
                $accountIds = \Modules\Management\AccountManagement\AccountSubsidiaryLedger\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'purchase_id' => !empty($purchaseIds) ? $purchaseIds[array_rand($purchaseIds)] : null,
                'supplier_id' => !empty($supplierIds) ? $supplierIds[array_rand($supplierIds)] : null,
                'account_id' => !empty($accountIds) ? $accountIds[array_rand($accountIds)] : null,
                'payment_code' => $faker->text(150),
                'payment_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'payment_type' => $faker->text(150),
                'payment' => $faker->randomFloat(2, 0, 1000),
                'payment_note' => $faker->paragraph,
            ]);
        }
    }
}