<?php
namespace Modules\Management\CrmManagement\CustomerContactHistory\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CrmManagement\CustomerContactHistory\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CrmManagement\CustomerContactHistory\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $customerIds = \Modules\Management\CustomerManagement\Customer\Database\Models\Model::pluck('id')->toArray();
                $employeeIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'customer_id' => !empty($customerIds) ? $customerIds[array_rand($customerIds)] : null,
                'employee_id' => !empty($employeeIds) ? $employeeIds[array_rand($employeeIds)] : null,
                'date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'note' => $faker->paragraph,
                'contact_history_status' => $faker->randomElement(array (
  0 => 'planned',
  1 => 'held',
  2 => 'not_held',
)),
                'priority' => $faker->randomElement(array (
  0 => 'low',
  1 => 'normal',
  2 => 'medium',
  3 => 'high',
  4 => 'urgent',
  5 => 'immediate',
)),
            ]);
        }
    }
}