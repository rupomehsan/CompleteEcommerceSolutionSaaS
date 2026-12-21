<?php
namespace Modules\Management\CMSManagement\OrderForm\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\OrderForm\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\OrderForm\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading' => '🛒 অর্ডার করুন',
            'content' => json_encode([
                'subtitle' => 'ক্যাশ অন ডেলিভারি · কোনো অগ্রিম পেমেন্ট নেই',
            ]),
        ]);
    }
}
