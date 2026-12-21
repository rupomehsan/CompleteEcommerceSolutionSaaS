<?php
namespace Modules\Management\CMSManagement\HowItWorksStep\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\HowItWorksStep\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\HowItWorksStep\Database\Models\Model::class;

    /** How ordering works. */
    public function run(): void
    {
        $rows = [
            ['পণ্য বাছুন', 'পছন্দের পণ্য কার্টে যোগ করুন।'],
            ['ঠিকানা দিন', 'নাম, ফোন আর ঠিকানা লিখে অর্ডার করুন।'],
            ['পণ্য বুঝে নিন', 'পণ্য হাতে পেয়ে দাম পরিশোধ করুন।'],
        ];

        foreach ($rows as $i => [$title, $description]) {
            self::$model::create([
                'title' => $title,
                'description' => $description,
                'step_number' => $i + 1,
                'display_order' => $i + 1,
                'is_active' => 'yes',
            ]);
        }
    }
}
