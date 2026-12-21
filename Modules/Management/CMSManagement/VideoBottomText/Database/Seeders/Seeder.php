<?php
namespace Modules\Management\CMSManagement\VideoBottomText\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\VideoBottomText\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\VideoBottomText\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading'       => 'ঘড়ির প্রতিটি খুঁটিনাটি দেখুন ভিডিওতে',
            'subheading'    => 'জেনুইন লেদার স্ট্র্যাপ, স্টেইনলেস স্টিল কেস এবং স্ক্র্যাচ-রেজিস্ট্যান্ট গ্লাস — সবকিছু বিস্তারিতভাবে দেখানো হয়েছে।',
            'display_order' => 1,
        ]);
    }
}
