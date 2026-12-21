<?php
namespace Modules\Management\CMSManagement\WhyFromUs\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\WhyFromUs\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\WhyFromUs\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'title' => 'কেন আমাদের কাছ থেকে নিবেন?',
            'content' => json_encode([
                'pill_1_text' => '৭ দিনের রিপ্লেসমেন্ট গ্যারান্টি',
                'pill_2_text' => 'আজকের জন্য ডেলিভারি চার্জ',
                'pill_2_highlight' => 'সম্পূর্ণ ফ্রী',
                'cta_text' => '🖐 অর্ডার করুন',
                'cta_link' => '#orderForm',
                'note_text' => 'অর্ডার করতে নিচের ফর্মে আপনার নাম, পূর্ণ ঠিকানা এবং মোবাইল নাম্বার লিখুন।',
                'items' => [
                    '১০০% অরিজিনাল ও প্রিমিয়াম কোয়ালিটি ওয়াচ!',
                    'সারা দেশে ফাস্ট ডেলিভারি (মাত্র ৩-৫ দিনেই)',
                    '২ বছরের অফিশিয়াল ওয়ারেন্টি',
                    'অগ্রিম পেমেন্ট দিতে হবে না, হাতে পেয়ে তারপর পেমেন্ট করুন',
                ],
            ]),
        ]);
    }
}