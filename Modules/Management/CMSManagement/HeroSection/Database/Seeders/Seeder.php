<?php
namespace Modules\Management\CMSManagement\HeroSection\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\HeroSection\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\HeroSection\Database\Models\Model::class;

    public function run(): void
    {

        // description: 1st line = subtext under the heading, remaining lines = small badge pills.
        $description = "আপনার কি অনলাইনে আরও বেশি কাস্টমারের কাছে পৌঁছাতে এবং অর্ডার বাড়াতে চান? তাহলে এটি আপনার জন্য। নিজস্ব ওয়েবসাইট, অনলাইন অর্ডার, WhatsApp,Messenger এ অর্ডার, মোবাইল-ফ্রেন্ডলি ডিজাইন, সহজ অর্ডার ম্যানেজমেন্ট এবং আপনার নিজের ব্র্যান্ডে সম্পূর্ণ ডিজিটাল সমাধান—সবকিছু একসাথে। আজই আপনার রেস্টুরেন্টকে অনলাইনে নিয়ে আসুন এবং ব্যবসাকে আরও দ্রুত এগিয়ে নিন। 🚀\n"
            . "🎨 আধুনিক ডিজাইন\n"
            . "🎨 WhatsApp,Messenger এ অর্ডার\n"
            . "📦 সহজ অর্ডার ম্যানেজমেন্ট\n";
          

        self::$model::create([
            'heading'          => 'আপনার ব্যবসার জন্য সেরা ই-কমার্স সল্যুশন',
            'subheading'       => 'এখনই শুরু করুন',
            'description'      => $description,
            'button_text'      => 'যোগাযোগ করুন',
            'button_link'      => '#menu',
            'background_image' => 'default.png',
            'image_alt_text'   => 'ই-কমার্স সল্যুশন ব্যানার',
            'text_color'       => '#ffffff',
            'background_color' => '#1a1a2e',
            'is_active'        => 'yes',
            'display_order'    => 1,
        ]);
    }
}