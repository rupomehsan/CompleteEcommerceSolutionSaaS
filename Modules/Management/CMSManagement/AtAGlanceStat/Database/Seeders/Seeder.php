<?php
namespace Modules\Management\CMSManagement\AtAGlanceStat\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\AtAGlanceStat\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\AtAGlanceStat\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading' => 'এক নজরে',
            'content' => json_encode([
                ['value' => '৫০০০+', 'label' => 'সন্তুষ্ট গ্রাহক'],
                ['value' => '২ বছর', 'label' => 'ওয়ারেন্টি'],
                ['value' => '৩ ATM', 'label' => 'ওয়াটার রেজিস্ট্যান্ট'],
                ['value' => '১০০%', 'label' => 'অরিজিনাল'],
            ]),
        ]);
    }
}
