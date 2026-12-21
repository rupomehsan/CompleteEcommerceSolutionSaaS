<?php
namespace Modules\Management\CMSManagement\PriceHighlight\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\PriceHighlight\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\PriceHighlight\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading' => 'শুধুমাত্র প্রোডাক্টের দাম',
            'content' => json_encode([
                'package_1' => ['size' => 'লেদার স্ট্র্যাপ ভ্যারিয়েন্ট', 'price' => '২৪৯৯ টাকা'],
                'package_2' => ['size' => 'স্টিল চেইন ভ্যারিয়েন্ট', 'price' => '২৭৯৯ টাকা'],
            ]),
        ]);
    }
}
