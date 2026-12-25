<?php
namespace Modules\Management\MarketingManagement\SmsHistory\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\MarketingManagement\SmsHistory\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\MarketingManagement\SmsHistory\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $templateIds = \Modules\Management\MarketingManagement\SmsTemplate\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'template_id' => !empty($templateIds) ? $templateIds[array_rand($templateIds)] : null,
                'template_title' => $faker->text(255),
                'template_description' => $faker->paragraph,
                'sending_type' => $faker->randomElement(array (
  0 => 'individual',
  1 => 'everyone',
)),
                'individual_contact' => $faker->text(255),
                'sms_receivers' => $faker->randomElement(array (
  0 => 'no_order',
  1 => 'having_orders',
)),
                'min_order' => $faker->randomFloat(2, 0, 1000),
                'max_order' => $faker->randomFloat(2, 0, 1000),
                'min_order_value' => $faker->randomFloat(2, 0, 1000),
                'max_order_value' => $faker->randomFloat(2, 0, 1000),
            ]);
        }
    }
}