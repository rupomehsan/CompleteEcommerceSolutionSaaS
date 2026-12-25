<?php

namespace Modules\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ReviewManagement\Review\Database\Models\Model as Review;

/**
 * A visitor writes a review on the product page of the Professional storefront.
 * It is saved unpublished: the shop owner approves it under Reviews first.
 */
class PublicReviewController extends Controller
{
    private const THANKS = 'ধন্যবাদ! আপনার রিভিউ যাচাইয়ের পর প্রকাশ করা হবে।';

    public function store(Request $request, string $slug): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'rating'        => 'required|integer|between:1,5',
            'title'         => 'nullable|string|max:120',
            'review_text'   => 'required|string|min:5|max:2000',
            'website'       => 'nullable|string|max:255',   // hidden field: only bots fill it in
        ]);

        // A bot gets the same friendly answer and nothing is saved
        if (!empty($data['website'])) {
            return response()->json(['status' => 'success', 'message' => __(self::THANKS)]);
        }

        $product = Product::query()->where('status', 'active')->where('slug', $slug)->firstOrFail(['id']);

        $clean = fn (?string $text) => $text === null ? null : trim(strip_tags($text));

        Review::create([
            'product_id'        => $product->id,
            'customer_name'     => $clean($data['customer_name']),
            'rating'            => $data['rating'],
            'title'             => $clean($data['title'] ?? null) ?: null,
            'review_text'       => $clean($data['review_text']),
            'verified_purchase' => 0,
            'is_published'      => 0,
            'is_featured'       => 0,
            'status'            => 'active',
        ]);

        return response()->json(['status' => 'success', 'message' => __(self::THANKS)], 201);
    }
}
