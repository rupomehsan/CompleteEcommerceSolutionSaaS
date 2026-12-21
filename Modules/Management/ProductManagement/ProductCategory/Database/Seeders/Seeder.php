<?php
namespace Modules\Management\ProductManagement\ProductCategory\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ProductManagement\ProductCategory\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ProductManagement\ProductCategory\Database\Models\Model::class;

    public function run(): void
    {

        // NOTE: ids must stay 1-5 in this order — the Product seeder references
        // these category_id values directly (1=Clothing, 2=Electronics, ...).
        $categories = [
            ['category_name' => 'Clothing',        'description' => 'Apparel and fashion wear for everyday use.'],
            ['category_name' => 'Electronics',      'description' => 'Gadgets, devices and accessories.'],
            ['category_name' => 'Accessories',      'description' => 'Bags, wallets, sunglasses and other accessories.'],
            ['category_name' => 'Home & Lifestyle', 'description' => 'Everyday essentials for home and lifestyle.'],
            ['category_name' => 'Food & Beverage',  'description' => 'Meals, snacks and drinks.'],
        ];

        $created = [];
        foreach ($categories as $i => $category) {
            $created[] = self::$model::create([
                'category_name'       => $category['category_name'],
                'description'         => $category['description'],
                'category_image'      => 'default.png',
                'display_order'       => $i + 1,
                'parent_category_id'  => null,
            ]);
        }

        // Group the base categories under 2 parent categories so the storefront's
        // parent/child category filter (with sub-menu) has something to show.
        $fashionParent = self::$model::create([
            'category_name'      => 'Fashion & Accessories',
            'description'        => 'Clothing and accessories.',
            'category_image'     => 'default.png',
            'display_order'      => 6,
            'parent_category_id' => null,
        ]);
        $electronicsParent = self::$model::create([
            'category_name'      => 'Electronics & Home',
            'description'        => 'Electronics and home & lifestyle items.',
            'category_image'     => 'default.png',
            'display_order'      => 7,
            'parent_category_id' => null,
        ]);

        // $created: [0]=Clothing, [1]=Electronics, [2]=Accessories, [3]=Home & Lifestyle, [4]=Food & Beverage
        $created[0]->update(['parent_category_id' => $fashionParent->id]);     // Clothing
        $created[2]->update(['parent_category_id' => $fashionParent->id]);     // Accessories
        $created[1]->update(['parent_category_id' => $electronicsParent->id]); // Electronics
        $created[3]->update(['parent_category_id' => $electronicsParent->id]); // Home & Lifestyle
        // Food & Beverage ($created[4]) stays a standalone top-level category.
    }
}