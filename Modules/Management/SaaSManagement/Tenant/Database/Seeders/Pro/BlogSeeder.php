<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro;

use Illuminate\Database\Seeder;
use Modules\Management\BlogManagement\BlogCategory\Database\Models\Model as BlogCategory;

class BlogSeeder extends Seeder
{
    public static $model = \Modules\Management\BlogManagement\Blog\Database\Models\Model::class;

    public function run(): void
    {
        $category = BlogCategory::query()->orderBy('id')->first()
            ?? BlogCategory::create(['name' => 'কেনাকাটার টিপস', 'sort_order' => 1, 'is_active' => 1]);

        $posts = [
            ['অনলাইনে কেনাকাটার আগে যে ৫টি বিষয় দেখবেন', '<p>পণ্যের বিবরণ, ছবি, দাম, ডেলিভারি চার্জ আর ফেরতের নিয়ম। অর্ডারের আগে এই পাঁচটি বিষয় মিলিয়ে নিলে ঝামেলা কমে।</p><p>দোকানের ফোন নম্বর আর ঠিকানা আছে কিনা সেটাও দেখে নিন।</p>'],
            ['সঠিক সাইজ বাছবেন কীভাবে', '<p>নিজের মাপের সাথে সাইজ চার্ট মিলিয়ে নিন। দুই সাইজের মাঝামাঝি হলে বড়টি নেওয়া ভালো।</p>'],
        ];

        foreach ($posts as [$title, $content]) {
            self::$model::create([
                'title' => $title, 'content' => $content, 'blog_category_id' => $category->id,
                'is_published' => 1, 'publish_date' => now()->toDateString(), 'status' => 'active',
            ]);
        }
    }
}
