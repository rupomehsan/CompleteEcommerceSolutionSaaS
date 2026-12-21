<?php
namespace Modules\Management\ProductManagement\Product\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Illuminate\Support\Facades\DB;
use Modules\Management\ProductManagement\Product\Database\Models\Model;
use Modules\Management\ProductManagement\Attribute\Database\Models\AttributeOptionModel;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ProductManagement\Product\Database\Seeders\Seeder"
     * NOTE: Run the Attribute Seeder first so attribute_options IDs exist.
     */
    static $model = Model::class;

    public function run(): void
    {

        // Keyed by attribute name → option_value for easy lookup
        $options = AttributeOptionModel::with('attribute')
            ->get()
            ->groupBy(fn($o) => $o->attribute->name ?? '')
            ->map(fn($group) => $group->keyBy('option_value'));

        $id = fn(string $attr, string $val): ?int =>
            $options[$attr][$val]->id ?? null;

        $products = [
            // ── Clothing ──────────────────────────────────────────────────────────
            [
                'name'         => 'Premium Cotton T-Shirt',
                'description'  => 'Soft 100% combed cotton t-shirt with a relaxed fit. Ideal for everyday casual wear.',
                'image'        => 'default.png',
                'regular_price'=> 850,
                'sales_price'  => 699,
                'category_id'  => 1,
                'sku'          => 'CLT-TSH-001',
                'is_featured'  => 1,
                'quantity'     => 200,
                'attr_options' => [$id('Color','Black'), $id('Color','White'), $id('Color','Navy'),
                                   $id('Size','S'), $id('Size','M'), $id('Size','L'), $id('Size','XL'),
                                   $id('Material','Cotton')],
            ],
            [
                'name'         => 'Slim Fit Denim Jeans',
                'description'  => 'Classic slim-fit jeans crafted from premium stretch denim for all-day comfort.',
                'image'        => 'default.png',
                'regular_price'=> 2200,
                'sales_price'  => 1799,
                'category_id'  => 1,
                'sku'          => 'CLT-JNS-002',
                'is_featured'  => 1,
                'quantity'     => 150,
                'attr_options' => [$id('Color','Black'), $id('Color','Navy'), $id('Color','Gray'),
                                   $id('Size','S'), $id('Size','M'), $id('Size','L'), $id('Size','XL'), $id('Size','XXL'),
                                   $id('Material','Denim')],
            ],
            [
                'name'         => 'Silk Evening Dress',
                'description'  => 'Elegant floor-length evening dress made from pure silk fabric with a satin finish.',
                'image'        => 'default.png',
                'regular_price'=> 5500,
                'sales_price'  => 4999,
                'category_id'  => 1,
                'sku'          => 'CLT-DRS-003',
                'is_featured'  => 1,
                'quantity'     => 60,
                'attr_options' => [$id('Color','Red'), $id('Color','Black'), $id('Color','Purple'),
                                   $id('Size','XS'), $id('Size','S'), $id('Size','M'), $id('Size','L'),
                                   $id('Material','Silk')],
            ],
            [
                'name'         => 'Wool Winter Coat',
                'description'  => 'Double-breasted wool overcoat with a classic lapel collar. Perfect for cold seasons.',
                'image'        => 'default.png',
                'regular_price'=> 7500,
                'sales_price'  => 6499,
                'category_id'  => 1,
                'sku'          => 'CLT-COT-004',
                'is_featured'  => 0,
                'quantity'     => 80,
                'attr_options' => [$id('Color','Gray'), $id('Color','Brown'), $id('Color','Black'),
                                   $id('Size','M'), $id('Size','L'), $id('Size','XL'), $id('Size','XXL'),
                                   $id('Material','Wool')],
            ],
            [
                'name'         => 'Linen Summer Shirt',
                'description'  => 'Breathable linen shirt with a loose fit. Great for tropical and summer climates.',
                'image'        => 'default.png',
                'regular_price'=> 1500,
                'sales_price'  => 1199,
                'category_id'  => 1,
                'sku'          => 'CLT-SHT-005',
                'is_featured'  => 0,
                'quantity'     => 120,
                'attr_options' => [$id('Color','White'), $id('Color','Yellow'), $id('Color','Blue'),
                                   $id('Size','S'), $id('Size','M'), $id('Size','L'), $id('Size','XL'),
                                   $id('Material','Linen')],
            ],
            [
                'name'         => 'Polyester Sports Jacket',
                'description'  => 'Lightweight wind-resistant sports jacket with zippered pockets and elastic cuffs.',
                'image'        => 'default.png',
                'regular_price'=> 2800,
                'sales_price'  => 2299,
                'category_id'  => 1,
                'sku'          => 'CLT-JKT-006',
                'is_featured'  => 0,
                'quantity'     => 100,
                'attr_options' => [$id('Color','Black'), $id('Color','Blue'), $id('Color','Orange'),
                                   $id('Size','S'), $id('Size','M'), $id('Size','L'), $id('Size','XL'), $id('Size','XXL'),
                                   $id('Material','Polyester')],
            ],
            [
                'name'         => 'Velvet Blazer',
                'description'  => 'Slim-cut velvet blazer suitable for semi-formal events and stylish outings.',
                'image'        => 'default.png',
                'regular_price'=> 4200,
                'sales_price'  => 3699,
                'category_id'  => 1,
                'sku'          => 'CLT-BLZ-007',
                'is_featured'  => 1,
                'quantity'     => 50,
                'attr_options' => [$id('Color','Navy'), $id('Color','Black'), $id('Color','Purple'),
                                   $id('Size','S'), $id('Size','M'), $id('Size','L'),
                                   $id('Material','Velvet')],
            ],
            [
                'name'         => 'Casual Cotton Hoodie',
                'description'  => 'Warm pullover hoodie in 320gsm cotton fleece with a kangaroo pocket.',
                'image'        => 'default.png',
                'regular_price'=> 1800,
                'sales_price'  => 1499,
                'category_id'  => 1,
                'sku'          => 'CLT-HOD-008',
                'is_featured'  => 0,
                'quantity'     => 180,
                'attr_options' => [$id('Color','Gray'), $id('Color','Black'), $id('Color','White'), $id('Color','Pink'),
                                   $id('Size','S'), $id('Size','M'), $id('Size','L'), $id('Size','XL'), $id('Size','XXL'),
                                   $id('Material','Cotton')],
            ],

            // ── Electronics ───────────────────────────────────────────────────────
            [
                'name'         => 'Wireless Bluetooth Headphones',
                'description'  => 'Over-ear headphones with active noise cancellation, 30-hour battery, and Hi-Fi sound.',
                'image'        => 'default.png',
                'regular_price'=> 8500,
                'sales_price'  => 6999,
                'category_id'  => 2,
                'sku'          => 'ELC-HPH-009',
                'is_featured'  => 1,
                'quantity'     => 75,
                'attr_options' => [$id('Color','Black'), $id('Color','White'), $id('Color','Navy')],
            ],
            [
                'name'         => 'Smartphone Pro Max',
                'description'  => 'Flagship Android smartphone with 6.7" AMOLED display, 50MP camera, and 5G support.',
                'image'        => 'default.png',
                'regular_price'=> 75000,
                'sales_price'  => 69999,
                'category_id'  => 2,
                'sku'          => 'ELC-PHN-010',
                'is_featured'  => 1,
                'quantity'     => 40,
                'attr_options' => [$id('Color','Black'), $id('Color','White'), $id('Color','Blue'),
                                   $id('Storage','128GB'), $id('Storage','256GB'), $id('Storage','512GB')],
            ],
            [
                'name'         => 'True Wireless Earbuds',
                'description'  => 'Compact TWS earbuds with 24-hour total battery life, IPX4 water resistance.',
                'regular_price'=> 3500,
                'sales_price'  => 2799,
                'category_id'  => 2,
                'sku'          => 'ELC-EBD-011',
                'is_featured'  => 0,
                'quantity'     => 90,
                'attr_options' => [$id('Color','Black'), $id('Color','White'), $id('Color','Pink')],
            ],
            [
                'name'         => 'Portable Power Bank 20000mAh',
                'description'  => '20000mAh slim power bank with dual USB-A and USB-C output, 22.5W fast charging.',
                'regular_price'=> 2200,
                'sales_price'  => 1799,
                'category_id'  => 2,
                'sku'          => 'ELC-PWB-012',
                'is_featured'  => 0,
                'quantity'     => 130,
                'attr_options' => [$id('Color','Black'), $id('Color','White'), $id('Color','Blue')],
            ],
            [
                'name'         => 'Smart Watch Series 5',
                'description'  => 'Health-focused smartwatch with SpO2 monitor, GPS, sleep tracking, and 7-day battery.',
                'regular_price'=> 15000,
                'sales_price'  => 12999,
                'category_id'  => 2,
                'sku'          => 'ELC-SWT-013',
                'is_featured'  => 1,
                'quantity'     => 55,
                'attr_options' => [$id('Color','Black'), $id('Color','Gray'), $id('Color','Brown')],
            ],

            // ── Accessories ───────────────────────────────────────────────────────
            [
                'name'         => 'Genuine Leather Wallet',
                'description'  => 'Slim bi-fold wallet crafted from full-grain cowhide leather with RFID blocking.',
                'regular_price'=> 1800,
                'sales_price'  => 1499,
                'category_id'  => 3,
                'sku'          => 'ACC-WLT-014',
                'is_featured'  => 0,
                'quantity'     => 110,
                'attr_options' => [$id('Color','Brown'), $id('Color','Black'), $id('Color','Navy'),
                                   $id('Material','Leather')],
            ],
            [
                'name'         => 'Canvas Backpack 30L',
                'description'  => 'Durable 30-litre canvas backpack with padded laptop sleeve and multiple compartments.',
                'regular_price'=> 3200,
                'sales_price'  => 2699,
                'category_id'  => 3,
                'sku'          => 'ACC-BPK-015',
                'is_featured'  => 1,
                'quantity'     => 85,
                'attr_options' => [$id('Color','Black'), $id('Color','Gray'), $id('Color','Brown')],
            ],
            [
                'name'         => 'Polarized Sunglasses',
                'description'  => 'UV400 polarized sunglasses with lightweight TR90 frame for outdoor activities.',
                'regular_price'=> 1200,
                'sales_price'  => 999,
                'category_id'  => 3,
                'sku'          => 'ACC-SGL-016',
                'is_featured'  => 0,
                'quantity'     => 95,
                'attr_options' => [$id('Color','Black'), $id('Color','Brown'), $id('Color','Gray')],
            ],

            // ── Lifestyle / Home ──────────────────────────────────────────────────
            [
                'name'         => 'Stainless Steel Water Bottle 1L',
                'description'  => 'Double-walled vacuum insulated bottle keeps drinks cold 24h or hot 12h. BPA-free.',
                'regular_price'=> 950,
                'sales_price'  => 799,
                'category_id'  => 4,
                'sku'          => 'HME-WBT-017',
                'is_featured'  => 0,
                'quantity'     => 160,
                'attr_options' => [$id('Color','Black'), $id('Color','White'), $id('Color','Blue'), $id('Color','Pink'),
                                   $id('Weight','1kg')],
            ],
            [
                'name'         => 'Anti-Slip Yoga Mat',
                'description'  => '6mm thick NBR foam yoga mat with non-slip surface and carrying strap.',
                'regular_price'=> 1500,
                'sales_price'  => 1199,
                'category_id'  => 4,
                'sku'          => 'HME-YGM-018',
                'is_featured'  => 0,
                'quantity'     => 70,
                'attr_options' => [$id('Color','Black'), $id('Color','Purple'), $id('Color','Pink'), $id('Color','Blue')],
            ],
            [
                'name'         => 'Ceramic Coffee Mug Set (2-piece)',
                'description'  => 'Handcrafted 350ml ceramic mugs with comfortable grip handle and dishwasher-safe glaze.',
                'regular_price'=> 750,
                'sales_price'  => 599,
                'category_id'  => 4,
                'sku'          => 'HME-MUG-019',
                'is_featured'  => 0,
                'quantity'     => 200,
                'attr_options' => [$id('Color','White'), $id('Color','Black'), $id('Color','Brown')],
            ],
            [
                'name'         => 'Organic Green Tea (250g)',
                'description'  => 'Premium first-flush Darjeeling green tea. Rich in antioxidants with a mild grassy aroma.',
                'regular_price'=> 550,
                'sales_price'  => 449,
                'category_id'  => 5,
                'sku'          => 'FDB-TEA-020',
                'is_featured'  => 0,
                'quantity'     => 300,
                'attr_options' => [$id('Weight','250g'), $id('Weight','500g'), $id('Weight','1kg')],
            ],

            // ── Pizza ─────────────────────────────────────────────────────────────
            [
                'name'         => 'Pepperoni Pizza',
                'description'  => 'Classic hand-tossed pizza loaded with spicy pepperoni slices, mozzarella cheese, and tangy tomato sauce.',
                'regular_price'=> 550,
                'sales_price'  => 499,
                'category_id'  => 5,
                'sku'          => 'FDB-PZA-021',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large'), $id('Portion Size','Family Size'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium'), $id('Spice Level','Hot')],
            ],
            [
                'name'         => 'Margherita Pizza',
                'description'  => 'Traditional Italian pizza with fresh basil leaves, buffalo mozzarella, and San Marzano tomato sauce.',
                'regular_price'=> 480,
                'sales_price'  => 429,
                'category_id'  => 5,
                'sku'          => 'FDB-PZA-022',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large'), $id('Portion Size','Family Size'),
                                   $id('Spice Level','Mild')],
            ],
            [
                'name'         => 'BBQ Chicken Pizza',
                'description'  => 'Smoky BBQ-glazed chicken chunks with red onion, bell peppers, and a honey BBQ drizzle on a crispy crust.',
                'regular_price'=> 600,
                'sales_price'  => 549,
                'category_id'  => 5,
                'sku'          => 'FDB-PZA-023',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large'), $id('Portion Size','Family Size'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium'), $id('Spice Level','Hot')],
            ],
            [
                'name'         => 'Veggie Supreme Pizza',
                'description'  => 'Garden-fresh pizza topped with mushrooms, olives, capsicum, corn, onion, and extra cheese.',
                'regular_price'=> 520,
                'sales_price'  => 469,
                'category_id'  => 5,
                'sku'          => 'FDB-PZA-024',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium')],
            ],

            // ── Burgers ───────────────────────────────────────────────────────────
            [
                'name'         => 'Classic Beef Burger',
                'description'  => 'Juicy 150g beef patty with cheddar cheese, lettuce, tomato, pickles, and our signature sauce in a toasted brioche bun.',
                'regular_price'=> 320,
                'sales_price'  => 289,
                'category_id'  => 5,
                'sku'          => 'FDB-BGR-025',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Large'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium'), $id('Spice Level','Hot')],
            ],
            [
                'name'         => 'Crispy Chicken Burger',
                'description'  => 'Golden crispy fried chicken fillet topped with coleslaw, jalapeños, and spicy mayo in a sesame bun.',
                'regular_price'=> 299,
                'sales_price'  => 269,
                'category_id'  => 5,
                'sku'          => 'FDB-BGR-026',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Large'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium'), $id('Spice Level','Hot'), $id('Spice Level','Extra Hot')],
            ],
            [
                'name'         => 'Smoky BBQ Double Burger',
                'description'  => 'Double-stacked smoked beef patties with bacon strips, caramelized onions, BBQ sauce, and American cheese.',
                'regular_price'=> 450,
                'sales_price'  => 399,
                'category_id'  => 5,
                'sku'          => 'FDB-BGR-027',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Medium'), $id('Portion Size','Large'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium'), $id('Spice Level','Hot')],
            ],
            [
                'name'         => 'Veggie Bean Burger',
                'description'  => 'Plant-based black-bean patty with avocado smash, sun-dried tomatoes, and tahini dressing.',
                'regular_price'=> 280,
                'sales_price'  => 249,
                'category_id'  => 5,
                'sku'          => 'FDB-BGR-028',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium')],
            ],

            // ── Sides & Snacks ────────────────────────────────────────────────────
            [
                'name'         => 'Loaded French Fries',
                'description'  => 'Crispy golden fries topped with melted cheese, bacon bits, jalapeños, and sour cream dip.',
                'regular_price'=> 199,
                'sales_price'  => 179,
                'category_id'  => 5,
                'sku'          => 'FDB-SID-029',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Hot')],
            ],
            [
                'name'         => 'Buffalo Chicken Wings (8 pcs)',
                'description'  => 'Juicy oven-baked chicken wings tossed in fiery buffalo sauce, served with blue cheese dip and celery sticks.',
                'regular_price'=> 380,
                'sales_price'  => 349,
                'category_id'  => 5,
                'sku'          => 'FDB-SID-030',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Medium'), $id('Portion Size','Large'),
                                   $id('Spice Level','Medium'), $id('Spice Level','Hot'), $id('Spice Level','Extra Hot')],
            ],
            [
                'name'         => 'Garlic Bread with Cheese',
                'description'  => 'Toasted baguette slices brushed with herb garlic butter and melted mozzarella, served with marinara sauce.',
                'regular_price'=> 150,
                'sales_price'  => 129,
                'category_id'  => 5,
                'sku'          => 'FDB-SID-031',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium')],
            ],

            // ── Pasta & Mains ─────────────────────────────────────────────────────
            [
                'name'         => 'Spaghetti Carbonara',
                'description'  => 'Al dente spaghetti tossed in a rich egg and Pecorino Romano sauce with crispy pancetta and cracked black pepper.',
                'regular_price'=> 420,
                'sales_price'  => 379,
                'category_id'  => 5,
                'sku'          => 'FDB-PST-032',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large')],
            ],
            [
                'name'         => 'Penne Arrabbiata',
                'description'  => 'Spicy sun-dried tomato sauce with garlic, red chilli flakes, fresh basil, and Parmesan shavings over penne.',
                'regular_price'=> 380,
                'sales_price'  => 349,
                'category_id'  => 5,
                'sku'          => 'FDB-PST-033',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large'),
                                   $id('Spice Level','Medium'), $id('Spice Level','Hot'), $id('Spice Level','Extra Hot')],
            ],
            [
                'name'         => 'Grilled Chicken Sandwich',
                'description'  => 'Marinated grilled chicken breast with lettuce, tomato, cucumber, and honey mustard sauce in a whole-wheat roll.',
                'regular_price'=> 260,
                'sales_price'  => 229,
                'category_id'  => 5,
                'sku'          => 'FDB-SND-034',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'),
                                   $id('Spice Level','Mild'), $id('Spice Level','Medium')],
            ],

            // ── Desserts & Drinks ─────────────────────────────────────────────────
            [
                'name'         => 'Chocolate Lava Brownie',
                'description'  => 'Warm dark-chocolate brownie with a gooey molten centre, served with a scoop of vanilla ice cream.',
                'regular_price'=> 220,
                'sales_price'  => 199,
                'category_id'  => 5,
                'sku'          => 'FDB-DST-035',
                'is_featured'  => 1,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium')],
            ],
            [
                'name'         => 'Mango Lassi',
                'description'  => 'Chilled blended drink made with ripe Alphonso mangoes, thick yoghurt, a pinch of cardamom, and rose water.',
                'regular_price'=> 130,
                'sales_price'  => 110,
                'category_id'  => 5,
                'sku'          => 'FDB-DRK-036',
                'is_featured'  => 0,
                'quantity'     => 999,
                'attr_options' => [$id('Portion Size','Small'), $id('Portion Size','Medium'), $id('Portion Size','Large')],
            ],
        ];

        // Seed exactly 3 products per category (Clothing, Electronics, Accessories,
        // Home & Lifestyle, Food & Beverage) instead of just the first N in the list.
        $seedSkus = [
            'CLT-TSH-001', 'CLT-JNS-002', 'CLT-HOD-008', // Clothing
            'ELC-HPH-009', 'ELC-PHN-010', 'ELC-SWT-013', // Electronics
            'ACC-WLT-014', 'ACC-BPK-015', 'ACC-SGL-016', // Accessories
            'HME-WBT-017', 'HME-YGM-018', 'HME-MUG-019', // Home & Lifestyle
            'FDB-PZA-021', 'FDB-PZA-022', 'FDB-BGR-025', // Food & Beverage
        ];
        $selectedProducts = array_filter($products, fn($p) => in_array($p['sku'], $seedSkus));

        // SaaS: category ids differ per shop. The list above uses 1-5 meaning the
        // category seeded with that display_order in THIS shop.
        $categoryIds = \Modules\Management\ProductManagement\ProductCategory\Database\Models\Model::query()
            ->whereIn('display_order', [1, 2, 3, 4, 5])
            ->pluck('id', 'display_order');

        foreach ($selectedProducts as $productData) {
            $attrOptions = array_filter($productData['attr_options'] ?? []);
            unset($productData['attr_options']);
            $productData['image'] ??= 'default.png';
            $productData['category_id'] = $categoryIds[$productData['category_id']] ?? null;

            $product = self::$model::create($productData);

            if (!empty($attrOptions)) {
                $rows = array_map(fn($optId) => [
                    'product_id'          => $product->id,
                    'attribute_option_id' => $optId,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ], $attrOptions);

                DB::table('product_attribute_options')->insert($rows);
            }
        }
    }
}
