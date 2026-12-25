<?php
namespace Modules\Management\OrderManagement\OrderReturn\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\OrderManagement\OrderReturn\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\OrderManagement\OrderReturn\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $orderIds = \Modules\Management\OrderManagement\Order\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'return_no' => $faker->text(100),
                'order_id' => !empty($orderIds) ? $orderIds[array_rand($orderIds)] : null,
                'customer_name' => $faker->text(255),
                'customer_phone' => $faker->text(60),
                'reason' => $faker->randomElement(array (
  0 => 'damaged',
  1 => 'wrong_item',
  2 => 'not_as_described',
  3 => 'size_issue',
  4 => 'changed_mind',
  5 => 'other',
)),
                'return_status' => $faker->randomElement(array (
  0 => 'requested',
  1 => 'approved',
  2 => 'pickup_scheduled',
  3 => 'received',
  4 => 'rejected',
  5 => 'completed',
)),
                'return_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'quantity' => $faker->randomNumber(5),
                'return_amount' => $faker->randomFloat(2, 0, 1000),
                'pickup_address' => $faker->paragraph,
                'items_note' => $faker->paragraph,
                'admin_note' => $faker->paragraph,
            ]);
        }
    }
}