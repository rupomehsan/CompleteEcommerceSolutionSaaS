<?php
namespace Modules\Management\OrderManagement\OrderExchange\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\OrderManagement\OrderExchange\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\OrderManagement\OrderExchange\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $orderIds = \Modules\Management\OrderManagement\Order\Database\Models\Model::pluck('id')->toArray();
                $orderReturnIds = \Modules\Management\OrderManagement\OrderReturn\Database\Models\Model::pluck('id')->toArray();
                $oldProductIds = \Modules\Management\ProductManagement\Product\Database\Models\Model::pluck('id')->toArray();
                $newProductIds = \Modules\Management\ProductManagement\Product\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'exchange_no' => $faker->text(100),
                'order_id' => !empty($orderIds) ? $orderIds[array_rand($orderIds)] : null,
                'order_return_id' => !empty($orderReturnIds) ? $orderReturnIds[array_rand($orderReturnIds)] : null,
                'old_product_id' => !empty($oldProductIds) ? $oldProductIds[array_rand($oldProductIds)] : null,
                'new_product_id' => !empty($newProductIds) ? $newProductIds[array_rand($newProductIds)] : null,
                'customer_name' => $faker->text(255),
                'customer_phone' => $faker->text(60),
                'exchange_status' => $faker->randomElement(array (
  0 => 'requested',
  1 => 'approved',
  2 => 'shipped',
  3 => 'completed',
  4 => 'rejected',
)),
                'exchange_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'price_difference' => $faker->randomFloat(2, 0, 1000),
                'reason' => $faker->paragraph,
                'note' => $faker->paragraph,
            ]);
        }
    }
}