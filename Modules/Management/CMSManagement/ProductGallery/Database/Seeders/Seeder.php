<?php
namespace Modules\Management\CMSManagement\ProductGallery\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\ProductGallery\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\ProductGallery\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading' => 'ঘড়ির গ্যালারি',
            'images'  => json_encode([
                ['image' => 'default.png', 'tag_text' => '১০০% অরিজিনাল ওয়াচ!', 'product_code' => 'WCH-101'],
                ['image' => 'default.png', 'tag_text' => '', 'product_code' => ''],
                ['image' => 'default.png', 'tag_text' => '', 'product_code' => ''],
            ]),
        ]);
    }
}
