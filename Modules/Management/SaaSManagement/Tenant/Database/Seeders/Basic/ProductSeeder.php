<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\Basic;

use Illuminate\Database\Seeder;

/** Basic sells one product: one sample to replace. */
class ProductSeeder extends Seeder
{
    public static $model = \Modules\Management\ProductManagement\Product\Database\Models\Model::class;

    public function run(): void
    {
        self::$model::create([
            'name'          => 'রয়েল ক্লাসিক অটোমেটিক রিস্টওয়াচ',
            'description'   => 'জেনুইন লেদার স্ট্র্যাপ ও স্টেইনলেস স্টিল কেসে তৈরি প্রিমিয়াম অটোমেটিক ওয়াচ। ৩ ATM ওয়াটার রেজিস্ট্যান্ট, স্ক্র্যাচ-রেজিস্ট্যান্ট মিনারেল গ্লাস এবং ব্যাটারি ছাড়াই চলা সেলফ-ওয়াইন্ডিং মুভমেন্ট।',
            'regular_price' => 3500,
            'sales_price'   => 2499,
            'sku'           => 'WCH-101',
            'image'         => ['default.png'],
            'is_featured'   => 1,
            'quantity'      => 500,
            'status'        => 'active',
        ]);
    }
}
