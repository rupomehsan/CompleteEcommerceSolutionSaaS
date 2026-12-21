<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\Basic;

use Illuminate\Database\Seeder;

class HeroSeeder extends Seeder
{
    public static $model = \Modules\Management\CMSManagement\HeroSection\Database\Models\Model::class;

    public function run(): void
    {
        self::$model::create([
            'heading'          => 'প্রিমিয়াম অটোমেটিক রিস্টওয়াচ',
            'subheading'       => '১০০% অরিজিনাল ও ওয়াটার-রেজিস্ট্যান্ট',
            'description'      => 'স্টাইল আর সময়ানুবর্তিতার নিখুঁত সমন্বয়। ক্যাশ অন ডেলিভারি সুবিধা ও ২ বছরের ওয়ারেন্টিসহ আজই অর্ডার করুন।',
            'button_text'      => 'অর্ডার করুন',
            'button_link'      => '#orderForm',
            'background_image' => 'default.png',
            'type'             => 'image',
            'image_alt_text'   => 'Hero Banner',
            'is_active'        => 'yes',
            'display_order'    => 1,
        ]);
    }
}
