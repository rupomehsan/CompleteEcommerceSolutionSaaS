<?php
namespace Modules\Management\PromoCodeManagement\PromoCode\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\PromoCodeManagement\PromoCode\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\PromoCodeManagement\PromoCode\Database\Models\Model::class;

    /** Demo promo codes for the local demo shops. */
    public function run(): void
    {
        $codes = [
            ['code' => 'WELCOME10', 'description' => 'প্রথম অর্ডারে ১০% ছাড়', 'discount_type' => 'percentage', 'discount_value' => 10, 'minimum_order_amount' => 500, 'maximum_discount_amount' => 200],
            ['code' => 'SAVE50', 'description' => '১০০০ টাকার অর্ডারে ৫০ টাকা ছাড়', 'discount_type' => 'fixed', 'discount_value' => 50, 'minimum_order_amount' => 1000, 'maximum_discount_amount' => 50],
        ];

        foreach ($codes as $code) {
            self::$model::create($code + [
                'max_usage' => 100,
                'current_usage' => 0,
                'max_usage_per_customer' => 1,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addMonths(3),
                'is_active' => 'yes',
            ]);
        }
    }
}
