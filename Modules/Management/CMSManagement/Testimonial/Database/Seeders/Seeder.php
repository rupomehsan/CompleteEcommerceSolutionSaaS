<?php
namespace Modules\Management\CMSManagement\Testimonial\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\Testimonial\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\Testimonial\Database\Models\Model::class;

    public function run(): void
    {

        $reviews = [
            [
                'customer_name'     => 'রাকিব হাসান',
                'customer_location' => 'ঢাকা',
                'testimonial_text'  => 'পণ্যের মান ভালো, প্যাকেজিংও খুব সুন্দর ছিল।',
                'rating'            => 5,
            ],
            [
                'customer_name'     => 'সাদিয়া আক্তার',
                'customer_location' => 'চট্টগ্রাম',
                'testimonial_text'  => 'গিফট দিয়েছিলাম, খুব পছন্দ হয়েছে। গিফট বক্সটাও দারুণ ছিল।',
                'rating'            => 5,
            ],
            [
                'customer_name'     => 'ইমরান খান',
                'customer_location' => 'সিলেট',
                'testimonial_text'  => 'অরিজিনাল প্রোডাক্ট, ডেলিভারিও দ্রুত পেয়েছি। দাম অনুযায়ী কোয়ালিটি অসাধারণ।',
                'rating'            => 4,
            ],
            [
                'customer_name'     => 'তানভীর আহমেদ',
                'customer_location' => 'রাজশাহী',
                'testimonial_text'  => 'দ্বিতীয়বার অর্ডার করলাম। আগের মতোই ঠিক সময়ে পেয়েছি।',
                'rating'            => 5,
            ],
            [
                'customer_name'     => 'নুসরাত জাহান',
                'customer_location' => 'খুলনা',
                'testimonial_text'  => 'কাস্টমার সার্ভিস খুবই ভালো, অর্ডার করার পর থেকে ডেলিভারি পর্যন্ত সবকিছু স্মুথ ছিল।',
                'rating'            => 5,
            ],
        ];

        foreach ($reviews as $i => $r) {
            self::$model::create([
                'customer_name'     => $r['customer_name'],
                'customer_image'    => 'default.png',
                'customer_location' => $r['customer_location'],
                'testimonial_text'  => $r['testimonial_text'],
                'rating'            => $r['rating'],
                'from_order_id'     => null,
                'is_featured'       => true,
                'is_published'      => true,
                'display_order'     => $i + 1,
            ]);
        }
    }
}
