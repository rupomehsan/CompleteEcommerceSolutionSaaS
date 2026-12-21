<?php
namespace Modules\Management\ReviewManagement\Review\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="Modules\Management\ReviewManagement\Review\Database\Seeders\Seeder"
     */
    static $model = \Modules\Management\ReviewManagement\Review\Database\Models\Model::class;

    /** Sample reviews for the local demo shops only (never part of a real signup). */
    public function run(): void
    {
        $products = \Modules\Management\ProductManagement\Product\Database\Models\Model::query()->orderBy('id')->limit(6)->get();
        $samples = [
            ['রাকিব হাসান', 'ঢাকা', 5, 'ছবির সাথে মিল আছে, মান ভালো।'],
            ['সাদিয়া আক্তার', 'চট্টগ্রাম', 5, 'দুই দিনে হাতে পেয়েছি। প্যাকেজিং সুন্দর ছিল।'],
            ['ইমরান খান', 'সিলেট', 4, 'দাম অনুযায়ী ভালো। ডেলিভারি একটু দেরি হয়েছে।'],
        ];

        foreach ($products as $product) {
            foreach ($samples as [$name, $location, $rating, $text]) {
                self::$model::create([
                    'product_id' => $product->id,
                    'customer_name' => $name,
                    'customer_location' => $location,
                    'rating' => $rating,
                    'review_text' => $text,
                    'verified_purchase' => 1,
                    'is_published' => 1,
                    'helpful_count' => 0,
                    'unhelpful_count' => 0,
                ]);
            }
        }
    }
}
