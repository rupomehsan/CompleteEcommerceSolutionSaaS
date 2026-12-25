<?php
namespace Modules\Management\OrderManagement\OrderRefund\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\OrderManagement\OrderRefund\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\OrderManagement\OrderRefund\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $orderIds = \Modules\Management\OrderManagement\Order\Database\Models\Model::pluck('id')->toArray();
                $orderReturnIds = \Modules\Management\OrderManagement\OrderReturn\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'refund_no' => $faker->text(100),
                'order_id' => !empty($orderIds) ? $orderIds[array_rand($orderIds)] : null,
                'order_return_id' => !empty($orderReturnIds) ? $orderReturnIds[array_rand($orderReturnIds)] : null,
                'customer_name' => $faker->text(255),
                'customer_phone' => $faker->text(60),
                'refund_method' => $faker->randomElement(array (
  0 => 'original_payment',
  1 => 'cash',
  2 => 'bkash',
  3 => 'nagad',
  4 => 'bank',
  5 => 'store_credit',
)),
                'refund_status' => $faker->randomElement(array (
  0 => 'pending',
  1 => 'approved',
  2 => 'processed',
  3 => 'rejected',
)),
                'refund_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'refund_amount' => $faker->randomFloat(2, 0, 1000),
                'trx_id' => $faker->text(255),
                'reason' => $faker->paragraph,
                'note' => $faker->paragraph,
            ]);
        }
    }
}