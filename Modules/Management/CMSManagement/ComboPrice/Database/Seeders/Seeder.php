<?php
namespace Modules\Management\CMSManagement\ComboPrice\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\CMSManagement\ComboPrice\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\CMSManagement\ComboPrice\Database\Models\Model::class;

    public function run(): void
    {

        self::$model::create([
            'heading' => 'আমাদের কম্বো প্যাকেজের',
            'content' => json_encode([
                'highlight_text' => 'সাইজ ও দাম',
                'packages' => [
                    ['size' => 'ঘড়ি + এক্সট্রা স্ট্র্যাপ', 'price' => '২৯০০ টাকা', 'note' => '১টি এক্সট্রা লেদার স্ট্র্যাপসহ'],
                    ['size' => 'ঘড়ি + গিফট বক্স', 'price' => '৩৪০০ টাকা', 'note' => 'প্রিমিয়াম গিফট বক্স ও ২টি এক্সট্রা স্ট্র্যাপসহ'],
                ],
            ]),
        ]);
    }
}
