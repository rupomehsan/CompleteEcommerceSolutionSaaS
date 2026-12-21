<?php
namespace Modules\Management\DeliveryManagement\DeliveryArea\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\DeliveryManagement\DeliveryArea\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model::class;

    public function run(): void
    {

        $areas = [
            // ── Inside Dhaka city ────────────────────────────────────────────────
            ['area_name' => 'Inside Dhaka',    'division' => 'Dhaka', 'district' => 'Dhaka', 'thana' => '',    'delivery_days' => 1, 'delivery_charge' => 60],
            ['area_name' => 'Outside Dhaka',      'division' => '', 'district' => '', 'thana' => '',      'delivery_days' => 1, 'delivery_charge' => 120],
       

         
        ];

        foreach ($areas as $area) {
            self::$model::create([
                'area_name'       => $area['area_name'],
                'division'        => $area['division'],
                'district'        => $area['district'],
                'thana'           => $area['thana'],
                'delivery_days'   => $area['delivery_days'],
                'delivery_charge' => $area['delivery_charge'],
                'is_available'    => 'yes',
                'cod_available'   => 'yes',
            ]);
        }
    }
}