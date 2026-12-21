<?php
namespace Modules\Management\CMSManagement\HowToGet\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\HowToGet\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\HowToGet\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'title' => 'কিভাবে পাবেন?',
            'content' => json_encode([
                ['num' => '১', 'title' => 'অর্ডার করুন',   'description' => 'নিচের ফর্মে আপনার নাম, ফোন ও ঠিকানা দিন'],
                ['num' => '২', 'title' => 'কনফার্ম করুন',  'description' => 'আমাদের টিম ফোন করে অর্ডার নিশ্চিত করবে'],
                ['num' => '৩', 'title' => 'ডেলিভারি পান',  'description' => '৩-৫ কার্যদিবসের মধ্যে দরজায় পৌঁছে যাবে'],
                ['num' => '৪', 'title' => 'পেমেন্ট করুন',  'description' => 'পণ্য হাতে পেয়ে ক্যাশ অন ডেলিভারি সুবিধা'],
            ]),
        ]);
    }
}
