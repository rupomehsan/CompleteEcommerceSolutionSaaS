<?php
namespace Modules\Management\CrmManagement\SupportTicket\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CrmManagement\SupportTicket\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CrmManagement\SupportTicket\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();
        self::$model::truncate();

                $supportTakenByIds = \Modules\Management\UserManagement\User\Database\Models\Model::pluck('id')->toArray();

        for ($i = 1; $i <= 100; $i++) {
            self::$model::create([                'ticket_no' => $faker->text(100),
                'support_taken_by' => !empty($supportTakenByIds) ? $supportTakenByIds[array_rand($supportTakenByIds)] : null,
                'subject' => $faker->text(255),
                'message' => $faker->paragraph,
                'attachment' => $faker->word,
                'ticket_status' => $faker->randomElement(array (
  0 => 'pending',
  1 => 'in_progress',
  2 => 'solved',
  3 => 'rejected',
  4 => 'on_hold',
)),
            ]);
        }
    }
}