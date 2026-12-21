<?php
namespace Modules\Management\CMSManagement\BenefitCard\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\BenefitCard\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\BenefitCard\Database\Models\Model::class;

    /** Reasons to buy that are true for any shop with cash on delivery. */
    public function run(): void
    {
        $rows = [
            ['🚚', 'সারা দেশে ডেলিভারি', 'ঢাকার ভেতরে ও বাইরে হোম ডেলিভারি।'],
            ['💵', 'ক্যাশ অন ডেলিভারি', 'পণ্য হাতে পেয়ে টাকা দিন।'],
            ['↩️', 'সহজ রিটার্ন', 'সমস্যা হলে ৭ দিনের মধ্যে জানান।'],
            ['📞', 'ফোনে সাহায্য', 'যেকোনো প্রশ্নে আমাদের কল করুন।'],
        ];

        foreach ($rows as $i => [$icon, $title, $description]) {
            self::$model::create([
                'icon' => $icon,
                'title' => $title,
                'description' => $description,
                'display_order' => $i + 1,
                'is_active' => 'yes',
            ]);
        }
    }
}
