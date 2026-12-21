<?php
namespace Modules\Management\ProductManagement\Attribute\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Modules\Management\ProductManagement\Attribute\Database\Models\Model;
use Modules\Management\ProductManagement\Attribute\Database\Models\AttributeOptionModel;

class Seeder extends SeederClass
{
    static $model = Model::class;

    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ProductManagement\Attribute\Database\Seeders\Seeder"
     */
    public function run(): void
    {

        $attributes = [
            [
                'name'          => 'Color',
                'description'   => 'Product color variants',
                'display_order' => 1,
                'is_active'     => 'yes',
                'options' => [
                    ['option_value' => 'Red',    'color_code' => '#FF0000', 'display_order' => 1],
                    ['option_value' => 'Blue',   'color_code' => '#0000FF', 'display_order' => 2],
                    ['option_value' => 'Green',  'color_code' => '#228B22', 'display_order' => 3],
                    ['option_value' => 'Black',  'color_code' => '#000000', 'display_order' => 4],
                    ['option_value' => 'White',  'color_code' => '#FFFFFF', 'display_order' => 5],
                    ['option_value' => 'Yellow', 'color_code' => '#FFD700', 'display_order' => 6],
                    ['option_value' => 'Pink',   'color_code' => '#FF69B4', 'display_order' => 7],
                    ['option_value' => 'Purple', 'color_code' => '#800080', 'display_order' => 8],
                    ['option_value' => 'Orange', 'color_code' => '#FF8C00', 'display_order' => 9],
                    ['option_value' => 'Brown',  'color_code' => '#8B4513', 'display_order' => 10],
                    ['option_value' => 'Gray',   'color_code' => '#808080', 'display_order' => 11],
                    ['option_value' => 'Navy',   'color_code' => '#001F5B', 'display_order' => 12],
                ],
            ],
            [
                'name'          => 'Size',
                'description'   => 'Clothing and apparel sizes',
                'display_order' => 2,
                'is_active'     => 'yes',
                'options' => [
                    ['option_value' => 'XS',  'color_code' => null, 'display_order' => 1],
                    ['option_value' => 'S',   'color_code' => null, 'display_order' => 2],
                    ['option_value' => 'M',   'color_code' => null, 'display_order' => 3],
                    ['option_value' => 'L',   'color_code' => null, 'display_order' => 4],
                    ['option_value' => 'XL',  'color_code' => null, 'display_order' => 5],
                    ['option_value' => 'XXL', 'color_code' => null, 'display_order' => 6],
                    ['option_value' => '3XL', 'color_code' => null, 'display_order' => 7],
                ],
            ],
            [
                'name'          => 'Material',
                'description'   => 'Fabric and material composition',
                'display_order' => 3,
                'is_active'     => 'yes',
                'options' => [
                    ['option_value' => 'Cotton',    'color_code' => null, 'display_order' => 1],
                    ['option_value' => 'Polyester', 'color_code' => null, 'display_order' => 2],
                    ['option_value' => 'Silk',      'color_code' => null, 'display_order' => 3],
                    ['option_value' => 'Wool',      'color_code' => null, 'display_order' => 4],
                    ['option_value' => 'Linen',     'color_code' => null, 'display_order' => 5],
                    ['option_value' => 'Denim',     'color_code' => null, 'display_order' => 6],
                    ['option_value' => 'Leather',   'color_code' => null, 'display_order' => 7],
                    ['option_value' => 'Velvet',    'color_code' => null, 'display_order' => 8],
                ],
            ],
            [
                'name'          => 'Weight',
                'description'   => 'Product weight / pack size',
                'display_order' => 4,
                'is_active'     => 'yes',
                'options' => [
                    ['option_value' => '100g', 'color_code' => null, 'display_order' => 1],
                    ['option_value' => '250g', 'color_code' => null, 'display_order' => 2],
                    ['option_value' => '500g', 'color_code' => null, 'display_order' => 3],
                    ['option_value' => '1kg',  'color_code' => null, 'display_order' => 4],
                    ['option_value' => '2kg',  'color_code' => null, 'display_order' => 5],
                    ['option_value' => '5kg',  'color_code' => null, 'display_order' => 6],
                ],
            ],
            [
                'name'          => 'Storage',
                'description'   => 'Storage capacity for electronic products',
                'display_order' => 5,
                'is_active'     => 'yes',
                'options' => [
                    ['option_value' => '32GB',  'color_code' => null, 'display_order' => 1],
                    ['option_value' => '64GB',  'color_code' => null, 'display_order' => 2],
                    ['option_value' => '128GB', 'color_code' => null, 'display_order' => 3],
                    ['option_value' => '256GB', 'color_code' => null, 'display_order' => 4],
                    ['option_value' => '512GB', 'color_code' => null, 'display_order' => 5],
                    ['option_value' => '1TB',   'color_code' => null, 'display_order' => 6],
                ],
            ],
            [
                'name'          => 'Portion Size',
                'description'   => 'Serving / portion size for food products',
                'display_order' => 6,
                'is_active'     => 'yes',
                'options' => [
                    ['option_value' => 'Small',       'color_code' => null, 'display_order' => 1],
                    ['option_value' => 'Medium',      'color_code' => null, 'display_order' => 2],
                    ['option_value' => 'Large',       'color_code' => null, 'display_order' => 3],
                    ['option_value' => 'Family Size', 'color_code' => null, 'display_order' => 4],
                ],
            ],
            [
                'name'          => 'Spice Level',
                'description'   => 'Heat / spice intensity for food products',
                'display_order' => 7,
                'is_active'     => 'yes',
                'options' => [
                    ['option_value' => 'Mild',       'color_code' => '#A8D5A2', 'display_order' => 1],
                    ['option_value' => 'Medium',     'color_code' => '#F6C90E', 'display_order' => 2],
                    ['option_value' => 'Hot',        'color_code' => '#F4793B', 'display_order' => 3],
                    ['option_value' => 'Extra Hot',  'color_code' => '#C0392B', 'display_order' => 4],
                ],
            ],
        ];

        foreach ($attributes as $attributeData) {
            $options = $attributeData['options'];
            unset($attributeData['options']);

            $attribute = Model::create($attributeData);

            foreach ($options as $option) {
                AttributeOptionModel::create([
                    'attribute_id'  => $attribute->id,
                    'option_value'  => $option['option_value'],
                    'color_code'    => $option['color_code'],
                    'display_order' => $option['display_order'],
                    'is_active'     => 'yes',
                ]);
            }
        }
    }
}
