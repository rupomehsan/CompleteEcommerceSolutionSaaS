<?php
namespace Modules\Management\CrmManagement\CustomerNextContactDate\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CrmManagement\CustomerNextContactDate\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CrmManagement\CustomerNextContactDate\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $customerIds = \Modules\Management\CustomerManagement\Customer\Database\Models\Model::pluck('id')->toArray();
                $employeeIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'customer_id' => !empty($customerIds) ? $customerIds[array_rand($customerIds)] : null,
                'employee_id' => !empty($employeeIds) ? $employeeIds[array_rand($employeeIds)] : null,
                'next_date' => $faker->dateTime()->format('Y-m-d H:i:s'),
                'contact_status' => $faker->randomElement(array (
  0 => 'pending',
  1 => 'missed',
  2 => 'done',
)),
            ]);
        }
    }
}