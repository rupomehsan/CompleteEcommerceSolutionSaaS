<?php
namespace Modules\Management\CMSManagement\ProductUseBenefit\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\ProductUseBenefit\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\ProductUseBenefit\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading' => 'প্রোডাক্ট ব্যবহারের',
            'content' => json_encode([
                'highlight_text' => 'সুবিধা',
                'items' => [
                    'প্রতিদিনের অফিস বা ক্যাজুয়াল লুকের সাথে দারুণ মানানসই',
                    'হালকা ওজন, দীর্ঘসময় পরে থাকলেও আরামদায়ক',
                    'ওয়াটার রেজিস্ট্যান্ট হওয়ায় হাত ধোয়া বা হালকা বৃষ্টিতে ভয় নেই',
                    'স্ক্র্যাচ-রেজিস্ট্যান্ট গ্লাস দীর্ঘদিন নতুনের মতো থাকে',
                    'প্রিমিয়াম গিফট বক্সসহ — উপহার দেওয়ার জন্য আদর্শ',
                    'সকল বয়সের জন্য উপযোগী — পুরুষ ও নারী উভয়ের জন্য মানানসই ডিজাইন',
                ],
            ]),
        ]);
    }
}
