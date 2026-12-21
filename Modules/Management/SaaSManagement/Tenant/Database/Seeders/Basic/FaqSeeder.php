<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\Basic;

use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public static $model = \Modules\Management\FAQManagement\FAQ\Database\Models\Model::class;

    public function run(): void
    {
        $faqs = [
            ['প্রোডাক্ট', 'ঘড়িটি কি ওয়াটারপ্রুফ?', 'ঘড়িটি ৩ ATM পর্যন্ত ওয়াটার রেজিস্ট্যান্ট। হাত ধোয়া বা হালকা বৃষ্টিতে পরা যাবে, তবে সাঁতার বা ডাইভিং-এর জন্য নয়।'],
            ['ওয়ারেন্টি', 'ওয়ারেন্টি কতদিনের?', 'প্রতিটি ঘড়ির সাথে ২ বছরের ওয়ারেন্টি দেওয়া হয়।'],
            ['প্রোডাক্ট', 'ঘড়ির ব্যাটারি পরিবর্তন করতে হয় কি?', 'না, এটি সেলফ-ওয়াইন্ডিং অটোমেটিক মুভমেন্ট। হাতে পরলেই চার্জ হয়।'],
            ['ডেলিভারি', 'অর্ডার করার পর কতদিনে ডেলিভারি পাব?', 'সাধারণত ঢাকার ভেতরে ১-২ কার্যদিবস এবং ঢাকার বাইরে ৩-৫ কার্যদিবসের মধ্যে।'],
            ['পেমেন্ট', 'পেমেন্ট কীভাবে করতে হবে?', 'পণ্য হাতে পেয়ে টাকা দেবেন (ক্যাশ অন ডেলিভারি)।'],
            ['অভিযোগ', 'রিপ্লেসমেন্ট বা রিটার্ন করতে চাইলে কী করব?', 'ডেলিভারির ৭ দিনের মধ্যে প্রোডাক্টে কোনো সমস্যা থাকলে আমাদের সাথে যোগাযোগ করুন।'],
        ];

        foreach ($faqs as $i => [$category, $question, $answer]) {
            self::$model::create([
                'question' => $question, 'answer' => $answer, 'category' => $category,
                'display_order' => $i + 1, 'is_active' => 'yes', 'view_count' => 0, 'helpful_count' => 0,
            ]);
        }
    }
}
