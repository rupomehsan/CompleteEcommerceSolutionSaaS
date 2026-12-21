<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro;

use Illuminate\Database\Seeder;

class HeroSeeder extends Seeder
{
    public static $model = \Modules\Management\CMSManagement\HeroSection\Database\Models\Model::class;

    public function run(): void
    {
        self::$model::create([
            'heading'       => 'প্রতিদিনের দরকারি সব পণ্য এক জায়গায়',
            'subheading'    => 'পছন্দ করুন, অর্ডার দিন, পণ্য হাতে পেয়ে টাকা দিন। সারা দেশে ডেলিভারি।',
            'button_text'   => 'কেনাকাটা শুরু করুন',
            'button_link'   => '/shop',
            'type'          => 'image',
            'is_active'     => 'yes',
            'display_order' => 1,
        ]);
    }
}
