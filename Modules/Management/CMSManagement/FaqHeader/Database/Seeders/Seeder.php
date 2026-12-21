<?php
namespace Modules\Management\CMSManagement\FaqHeader\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\FaqHeader\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\FaqHeader\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'title' => 'প্রায়শই জিজ্ঞাসিত প্রশ্ন',
            'content' => json_encode([
                'icon' => '❓',
                'subtitle' => 'আপনার মনের প্রশ্নের উত্তর এখানে খুঁজে নিন',
            ]),
        ]);
    }
}