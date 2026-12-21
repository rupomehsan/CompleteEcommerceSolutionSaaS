<?php
namespace Modules\Management\CMSManagement\ProductDetail\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\ProductDetail\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\ProductDetail\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading'     => 'প্রোডাক্ট বিস্তারিত',
            'image'       => 'default.png',
            'title'       => 'রয়েল ক্লাসিক অটোমেটিক ওয়াচ সম্পর্কে জানুন',
            'description' => json_encode([
                ['icon' => '✅', 'text' => 'স্টেইনলেস স্টিল কেস ও জেনুইন লেদার স্ট্র্যাপ'],
                ['icon' => '✅', 'text' => '৩ ATM ওয়াটার রেজিস্ট্যান্ট'],
                ['icon' => '✅', 'text' => 'স্ক্র্যাচ-রেজিস্ট্যান্ট মিনারেল গ্লাস'],
                ['icon' => '✅', 'text' => '২ বছরের অফিশিয়াল ওয়ারেন্টি'],
            ]),
        ]);
    }
}
