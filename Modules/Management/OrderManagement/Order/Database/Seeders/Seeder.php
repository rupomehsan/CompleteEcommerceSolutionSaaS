<?php
namespace Modules\Management\OrderManagement\Order\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;
use Modules\Management\OrderManagement\Order\Database\Models\OrderItemModel as OrderItem;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\OrderManagement\Order\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\OrderManagement\Order\Database\Models\Model::class;

    /** Demo orders for the local demo shops, built from the shop's own products. */
    public function run(): void
    {
        $faker = Faker::create('bn_BD');
        $products = Product::query()->get();

        if ($products->isEmpty()) {
            return;
        }

        for ($i = 1; $i <= 30; $i++) {
            $lines = $products->random(min($products->count(), $faker->numberBetween(1, 3)))->map(function ($product) use ($faker) {
                $price = $product->sales_price ?: $product->regular_price ?: 0;
                $quantity = $faker->numberBetween(1, 3);

                return ['product_id' => $product->id, 'product_name' => $product->name, 'quantity' => $quantity, 'unit_price' => $price, 'total_price' => $price * $quantity];
            });

            $subtotal = $lines->sum('total_price');
            $shipping = $faker->randomElement([60, 120]);
            $status = $faker->randomElement(['pending', 'pending', 'confirmed', 'processing', 'shipped', 'delivered', 'delivered', 'cancelled', 'returned']);
            $createdAt = $faker->dateTimeBetween('-3 months');

            $order = self::$model::create([
                'order_number' => 'ORD-' . strtoupper($faker->bothify('????####')) . '-' . $createdAt->format('ymd'),
                'customer_name' => $faker->name,
                'customer_phone' => '01' . $faker->numberBetween(3, 9) . $faker->numerify('########'),
                'delivery_address' => $faker->streetAddress,
                'delivery_district' => $faker->randomElement(['ঢাকা', 'চট্টগ্রাম', 'সিলেট']),
                'delivered_date' => $status === 'delivered' ? $createdAt->format('Y-m-d') : null,
                'subtotal' => $subtotal,
                'shipping_charge' => $shipping,
                'discount_amount' => 0,
                'total_amount' => $subtotal + $shipping,
                'payment_method' => 'cash_on_delivery',
                'payment_status' => $status === 'delivered' ? 'completed' : 'pending',
                'order_status' => $status,
                'source' => 'website',
                'created_at' => $createdAt,
            ]);

            foreach ($lines as $line) {
                OrderItem::create($line + ['order_id' => $order->id]);
            }
        }
    }
}
