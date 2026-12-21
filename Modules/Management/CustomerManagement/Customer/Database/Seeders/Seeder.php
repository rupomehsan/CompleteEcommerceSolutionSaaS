<?php
namespace Modules\Management\CustomerManagement\Customer\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CustomerManagement\Customer\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CustomerManagement\Customer\Database\Models\Model::class;

    /** Demo customers for the local demo shops. */
    public function run(): void
    {
        $faker = Faker::create('bn_BD');

        for ($i = 1; $i <= 25; $i++) {
            $orders = $faker->numberBetween(1, 12);

            self::$model::create([
                'phone_number' => '01' . $faker->numberBetween(3, 9) . $faker->numerify('########'),
                'address' => $faker->streetAddress,
                'district' => $faker->randomElement(['ঢাকা', 'চট্টগ্রাম', 'সিলেট', 'খুলনা', 'রাজশাহী']),
                'total_orders' => $orders,
                'total_spent' => $orders * $faker->numberBetween(300, 1500),
                'lifetime_discount' => $faker->randomElement([0, 50, 100, 250]),
                'loyalty_points' => $orders * 10,
                'is_verified' => $faker->boolean,
                'last_order_date' => $faker->dateTimeBetween('-3 months')->format('Y-m-d'),
            ]);
        }
    }
}
