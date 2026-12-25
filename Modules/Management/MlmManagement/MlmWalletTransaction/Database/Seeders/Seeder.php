<?php
namespace Modules\Management\MlmManagement\MlmWalletTransaction\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\MlmManagement\MlmWalletTransaction\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\MlmManagement\MlmWalletTransaction\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $userIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();
                $mlmCommissionIds = \Modules\Management\MlmManagement\MlmCommission\Database\Models\Model::pluck('id')->toArray();
                $orderIds = \Modules\Management\OrderManagement\Order\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'user_id' => !empty($userIds) ? $userIds[array_rand($userIds)] : null,
                'mlm_commission_id' => !empty($mlmCommissionIds) ? $mlmCommissionIds[array_rand($mlmCommissionIds)] : null,
                'order_id' => !empty($orderIds) ? $orderIds[array_rand($orderIds)] : null,
                'transaction_type' => $faker->randomElement(array (
  0 => 'commission_credit',
  1 => 'withdrawal',
  2 => 'commission_reversal',
  3 => 'admin_adjustment',
  4 => 'other',
)),
                'amount' => $faker->randomFloat(2, 0, 1000),
                'balance_after' => $faker->randomFloat(2, 0, 1000),
                'description' => $faker->text(500),
                'notes' => $faker->paragraph,
            ]);
        }
    }
}