<?php
namespace Modules\Management\AccountManagement\Expense\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\AccountManagement\Expense\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\AccountManagement\Expense\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $categoryIds = \Modules\Management\AccountManagement\ExpenseCategory\Database\Models\Model::pluck('id')->toArray();
                $paymentTypeIds = \Modules\Management\AccountManagement\PaymentType\Database\Models\Model::pluck('id')->toArray();
                $accountIds = \Modules\Management\AccountManagement\AccountSubsidiaryLedger\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'category_id' => !empty($categoryIds) ? $categoryIds[array_rand($categoryIds)] : null,
                'payment_type_id' => !empty($paymentTypeIds) ? $paymentTypeIds[array_rand($paymentTypeIds)] : null,
                'account_id' => !empty($accountIds) ? $accountIds[array_rand($accountIds)] : null,
                'debit_account_id' => $faker->randomNumber(8),
                'credit_account_id' => $faker->randomNumber(8),
                'expense_code' => $faker->text(100),
                'expense_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'reference_no' => $faker->text(100),
                'expense_for' => $faker->text(255),
                'expense_amt' => $faker->randomFloat(2, 0, 1000),
                'note' => $faker->paragraph,
            ]);
        }
    }
}