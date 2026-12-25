<?php
namespace Modules\Management\MlmManagement\MlmWithdrawalRequest\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\MlmManagement\MlmWithdrawalRequest\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\MlmManagement\MlmWithdrawalRequest\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $userIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();
                $processedByIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();
                $walletTransactionIds = \Modules\Management\MlmManagement\MlmWalletTransaction\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'user_id' => !empty($userIds) ? $userIds[array_rand($userIds)] : null,
                'processed_by' => !empty($processedByIds) ? $processedByIds[array_rand($processedByIds)] : null,
                'wallet_transaction_id' => !empty($walletTransactionIds) ? $walletTransactionIds[array_rand($walletTransactionIds)] : null,
                'amount' => $faker->randomFloat(2, 0, 1000),
                'payment_method' => $faker->text(50),
                'payment_details' => $faker->paragraph,
                'request_status' => $faker->randomElement(array (
  0 => 'pending',
  1 => 'approved',
  2 => 'rejected',
  3 => 'processing',
  4 => 'completed',
)),
                'processed_at' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'admin_notes' => $faker->paragraph,
                'meta' => [$faker->word, $faker->word],
            ]);
        }
    }
}