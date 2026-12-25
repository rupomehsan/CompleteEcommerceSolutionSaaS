<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro;

use Illuminate\Database\Seeder;

/**
 * Starter slides for the business storefront's hero slider. They are plain colour slides (no images),
 * so a new shop looks finished at once; the owner replaces them from CMS > Hero section.
 * The first slide has no colour of its own, so it follows the shop's brand colour.
 */
class HeroSeeder extends Seeder
{
    public static $model = \Modules\Management\CMSManagement\HeroSection\Database\Models\Model::class;

    public function run(): void
    {
        foreach (self::slides() as $i => $slide) {
            self::$model::create($slide + ['type' => 'image', 'is_active' => 'yes', 'display_order' => $i + 1]);
        }
    }

    /** @return array<int, array<string, ?string>> */
    public static function slides(): array
    {
        return [
            [
                'subheading'  => 'আপনার নিজের অনলাইন শপ',
                'heading'     => 'প্রতিদিনের দরকারি সব পণ্য এক জায়গায়',
                'description' => 'পছন্দ করুন, অর্ডার দিন, পণ্য হাতে পেয়ে টাকা দিন। সারা দেশে ডেলিভারি।',
                'button_text' => 'কেনাকাটা শুরু করুন',
                'button_link' => '/shop',
                'background_color' => null,
            ],
            [
                'subheading'  => 'নতুন কালেকশন',
                'heading'     => 'এই সপ্তাহের নতুন পণ্য এসে গেছে',
                'description' => 'বাছাই করা মানসম্মত পণ্য, সাশ্রয়ী দামে।',
                'button_text' => 'নতুন পণ্য দেখুন',
                'button_link' => '/shop?sort=new',
                'background_color' => '#1f2a37',
            ],
            [
                'subheading'  => 'ক্যাশ অন ডেলিভারি',
                'heading'     => 'পণ্য হাতে পেয়ে টাকা দিন',
                'description' => 'কোনো অগ্রিম পেমেন্ট নেই। অর্ডারের পর আমরা কল করে কনফার্ম করি।',
                'button_text' => 'অর্ডার করুন',
                'button_link' => '/shop',
                'background_color' => '#a16207',
            ],
        ];
    }
}
