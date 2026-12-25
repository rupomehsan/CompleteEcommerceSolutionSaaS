<?php
namespace Modules\Management\MlmManagement\MlmCommission\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\MlmManagement\MlmCommission\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\MlmManagement\MlmCommission\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $orderIds = \Modules\Management\OrderManagement\Order\Database\Models\Model::pluck('id')->toArray();
                $buyerIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();
                $referrerIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'order_id' => !empty($orderIds) ? $orderIds[array_rand($orderIds)] : null,
                'buyer_id' => !empty($buyerIds) ? $buyerIds[array_rand($buyerIds)] : null,
                'referrer_id' => !empty($referrerIds) ? $referrerIds[array_rand($referrerIds)] : null,
                'level' => $faker->randomNumber(5),
                'commission_amount' => $faker->randomFloat(2, 0, 1000),
                'percentage_used' => $faker->randomFloat(2, 0, 1000),
                'commission_status' => $faker->randomElement(array (
  0 => 'pending',
  1 => 'approved',
  2 => 'paid',
  3 => 'rejected',
)),
                'notes' => $faker->paragraph,
            ]);
        }
    }
}