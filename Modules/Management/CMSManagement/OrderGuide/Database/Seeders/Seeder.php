<?php
namespace Modules\Management\CMSManagement\OrderGuide\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\OrderGuide\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\OrderGuide\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'title' => '📦 কিভাবে অর্ডার করবেন?',
            'content' => json_encode([
                'subtitle' => 'দুটি সহজ উপায়ে অর্ডার করুন — যেটা আপনার পছন্দ',
                'whatsapp_heading' => 'WhatsApp এ অর্ডার করুন',
                'whatsapp_cta' => 'WhatsApp এ যোগাযোগ করুন',
                'whatsapp_steps' => [
                    '🛒 মেনু থেকে পছন্দের আইটেম কার্টে যোগ করুন',
                    '📝 নাম, মোবাইল ও ঠিকানা পূরণ করুন',
                    '🚚 ডেলিভারি এলাকা সিলেক্ট করুন',
                    '💚 "WhatsApp এ অর্ডার করুন" বাটনে চাপ দিন',
                    '✅ WhatsApp খুলবে — অর্ডার তৈরি থাকবে, শুধু Send করুন',
                ],
                'messenger_heading' => 'Messenger এ অর্ডার করুন',
                'messenger_cta' => 'Messenger এ যোগাযোগ করুন',
                'messenger_steps' => [
                    '🛒 মেনু থেকে পছন্দের আইটেম কার্টে যোগ করুন',
                    '📝 নাম, মোবাইল ও ঠিকানা পূরণ করুন',
                    '🚚 ডেলিভারি এলাকা সিলেক্ট করুন',
                    '💙 নিচের বাটনে বা নেভিগেশনের Messenger আইকনে চাপ দিন',
                    '📋 অর্ডার কপি হবে — Messenger খুলবে, Paste করে Send করুন',
                ],
            ]),
        ]);
    }
}