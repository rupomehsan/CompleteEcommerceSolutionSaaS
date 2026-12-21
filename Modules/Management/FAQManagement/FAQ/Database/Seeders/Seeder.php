<?php
namespace Modules\Management\FAQManagement\FAQ\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\FAQManagement\FAQ\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\FAQManagement\FAQ\Database\Models\Model::class;

    public function run(): void
    {

        $faqs = [
            [
                'question'      => 'আপনারা কি হোম ডেলিভারি দেন?',
                'answer'        => 'হ্যাঁ, আমরা ঢাকার ভেতরে এবং বাইরে হোম ডেলিভারি দিয়ে থাকি। ডেলিভারি চার্জ এলাকাভেদে আলাদা হয়।',
                'category'      => 'ডেলিভারি',
                'display_order' => 1,
            ],
            [
                'question'      => 'অর্ডার করার পর কতক্ষণের মধ্যে ডেলিভারি পাব?',
                'answer'        => 'সাধারণত ঢাকার ভেতরে ৩০–৬০ মিনিটের মধ্যে এবং ঢাকার বাইরে ১–২ কার্যদিবসের মধ্যে ডেলিভারি দেওয়া হয়।',
                'category'      => 'ডেলিভারি',
                'display_order' => 2,
            ],
            [
                'question'      => 'অর্ডার ক্যান্সেল করতে চাইলে কী করব?',
                'answer'        => 'অর্ডার দেওয়ার ৩০ মিনিটের মধ্যে আমাদের হোয়াটসঅ্যাপ বা ফোনে যোগাযোগ করলে অর্ডার ক্যান্সেল করা সম্ভব।',
                'category'      => 'অর্ডার',
                'display_order' => 3,
            ],
            [
                'question'      => 'পেমেন্ট কীভাবে করতে হবে?',
                'answer'        => 'আমরা ক্যাশ অন ডেলিভারি (COD), বিকাশ, নগদ ও রকেটের মাধ্যমে পেমেন্ট গ্রহণ করি।',
                'category'      => 'পেমেন্ট',
                'display_order' => 4,
            ],
            [
                'question'      => 'খাবার কি তাজা ও স্বাস্থ্যসম্মতভাবে তৈরি করা হয়?',
                'answer'        => 'অবশ্যই। আমাদের সকল খাবার প্রতিদিন তাজা উপকরণ দিয়ে পরিষ্কার ও স্বাস্থ্যসম্মত পরিবেশে তৈরি করা হয়।',
                'category'      => 'খাবার',
                'display_order' => 5,
            ],
            [
                'question'      => 'মিনিমাম অর্ডার কত টাকার?',
                'answer'        => 'আমাদের মিনিমাম অর্ডার ২০০ টাকা। এর কম হলে ডেলিভারি সম্ভব নাও হতে পারে।',
                'category'      => 'অর্ডার',
                'display_order' => 6,
            ],
            [
                'question'      => 'কাস্টমাইজড অর্ডার বা স্পেশাল রিকোয়েস্ট কি দেওয়া যাবে?',
                'answer'        => 'হ্যাঁ, আপনি অর্ডার ফর্মের "বিশেষ নির্দেশনা" ঘরে আপনার পছন্দ বা চাহিদা লিখতে পারেন।',
                'category'      => 'অর্ডার',
                'display_order' => 7,
            ],
            [
                'question'      => 'প্রমো কোড কোথায় পাব এবং কীভাবে ব্যবহার করব?',
                'answer'        => 'আমাদের ফেসবুক পেজ ও WhatsApp-এ নিয়মিত প্রমো কোড শেয়ার করা হয়। অর্ডার ফর্মে "প্রমো কোড" ঘরে কোডটি লিখলেই ছাড় প্রযোজ্য হবে।',
                'category'      => 'অফার',
                'display_order' => 8,
            ],
            [
                'question'      => 'খাবার ঠান্ডা বা নষ্ট হয়ে আসলে কী করব?',
                'answer'        => 'ডেলিভারির সময় খাবারে কোনো সমস্যা হলে সঙ্গে সঙ্গে আমাদের সাথে যোগাযোগ করুন। আমরা পুনরায় পাঠাবো বা রিফান্ড দেব।',
                'category'      => 'অভিযোগ',
                'display_order' => 9,
            ],
            [
                'question'      => 'ব্যবসায়িক বা বাল্ক অর্ডার দেওয়া যাবে কি?',
                'answer'        => 'হ্যাঁ, অফিস পার্টি, অনুষ্ঠান বা বাল্ক অর্ডারের জন্য সরাসরি আমাদের ফোন বা WhatsApp-এ যোগাযোগ করুন। বিশেষ ছাড় পাওয়া যাবে।',
                'category'      => 'অর্ডার',
                'display_order' => 10,
            ],
        ];

        foreach ($faqs as $faq) {
            self::$model::create([
                'question'      => $faq['question'],
                'answer'        => $faq['answer'],
                'category'      => $faq['category'],
                'display_order' => $faq['display_order'],
                'is_active'     => 'yes',
                'view_count'    => 0,
                'helpful_count' => 0,
            ]);
        }
    }
}