<?php
namespace Modules\Management\AccountManagement\SupplierPayment\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\SupplierPayment\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\SupplierPayment\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $supplierIds = \Modules\Management\InventoryManagement\ProductSupplier\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'supplier_id' => !empty($supplierIds) ? $supplierIds[array_rand($supplierIds)] : null,
                'purchasepayment_id' => $faker->randomNumber(8),
                'payment_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'payment_type' => $faker->text(100),
                'payment' => $faker->randomFloat(2, 0, 1000),
                'payment_note' => $faker->paragraph,
            ]);
        }
    }
}