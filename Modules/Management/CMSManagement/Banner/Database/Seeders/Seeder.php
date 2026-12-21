<?php
namespace Modules\Management\CMSManagement\Banner\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\Banner\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\Banner\Database\Models\Model::class;

    /** One switched-off sample banner, so the form shows what goes where. */
    public function run(): void
    {
        self::$model::create([
            'title' => 'নমুনা ব্যানার',
            'description' => 'নিজের ছবি দিয়ে চালু করুন।',
            'banner_image' => 'default.png',
            'banner_image_mobile' => 'default.png',
            'button_text' => 'দেখুন',
            'button_link' => '/shop',
            'alt_text' => 'নমুনা ব্যানার',
            'is_active' => 'no',
            'display_order' => 1,
        ]);
    }
}
