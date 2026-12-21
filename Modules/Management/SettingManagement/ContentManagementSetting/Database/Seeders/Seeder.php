<?php
namespace Modules\Management\SettingManagement\ContentManagementSetting\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\SettingManagement\ContentManagementSetting\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\SettingManagement\ContentManagementSetting\Database\Models\Model::class;

    public function run(): void
    {

        // One row per homepage section component — title is the machine-readable
        // section key the frontend matches against to decide show/hide.
        $sections = [
            'hero',
            'video_bottom_text',
            'product_gallery',
            'at_a_glance',
            'product_details',
            'why_choose_us',
            'trust_strip',
            'combo_price',
            'price_highlight',
            'product_use_benefits',
            'why_from_us',
            'how_to_get',
            'reviews',
            'order_form',
            'order_guide',
            'faq',
        ];

        foreach ($sections as $key) {
            self::$model::create([
                'title' => $key,
                'is_active' => 'yes',
            ]);
        }
    }
}
