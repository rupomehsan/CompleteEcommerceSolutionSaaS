<?php
namespace Modules\Management\CMSManagement\TrustStripItem\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\TrustStripItem\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\TrustStripItem\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading' => 'ট্রাস্ট স্ট্রিপ',
            'content' => json_encode([
                ['icon' => '🏆', 'text' => '১০০% অরিজিনাল ওয়াচ'],
                ['icon' => '🚚', 'text' => 'ফ্রি ডেলিভারি'],
                ['icon' => '🔄', 'text' => '৭ দিনের রিপ্লেসমেন্ট গ্যারান্টি'],
                ['icon' => '🛡️', 'text' => '২ বছরের ওয়ারেন্টি'],
            ]),
        ]);
    }
}
