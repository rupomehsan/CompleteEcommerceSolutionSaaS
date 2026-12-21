<?php

namespace Modules\Management\PromoCodeManagement\PromoCode\Services;

use Modules\Management\PromoCodeManagement\PromoCode\Database\Models\Model as PromoCode;

/**
 * Single source of truth for promo-code validation and discount maths.
 * Used by the public "apply promo" endpoint (preview) and by place-order
 * (authoritative, server-side) so the two can never disagree.
 */
class PromoService
{
    /**
     * Validate a promo code against a subtotal.
     *
     * @return array{ok: bool, discount: float, code: ?string, message: string, status: int}
     */
    public static function evaluate(?string $rawCode, float $subtotal): array
    {
        $code = strtoupper(trim((string) $rawCode));

        if ($code === '') {
            return self::fail('প্রোমো কোড লিখুন।', 422);
        }

        $promo = PromoCode::where('code', $code)
            ->where('status', 'active')
            ->where('is_active', 'yes')
            ->first();

        if (!$promo) {
            return self::fail('অবৈধ প্রোমো কোড।', 404);
        }

        if ($promo->valid_from && now()->lt($promo->valid_from)) {
            return self::fail('এই প্রোমো কোড এখনো চালু হয়নি।', 422);
        }

        if ($promo->valid_until && now()->gt($promo->valid_until)) {
            return self::fail('প্রোমো কোডের মেয়াদ শেষ হয়ে গেছে।', 422);
        }

        if ($promo->minimum_order_amount && $subtotal < (float) $promo->minimum_order_amount) {
            return self::fail("ন্যূনতম অর্ডার ৳{$promo->minimum_order_amount} হতে হবে।", 422);
        }

        if ($promo->max_usage && $promo->current_usage >= $promo->max_usage) {
            return self::fail('এই প্রোমো কোডের ব্যবহার সীমা শেষ।', 422);
        }

        if ($promo->discount_type === 'percentage') {
            $discount = ($subtotal * (float) $promo->discount_value) / 100;
            if ($promo->maximum_discount_amount && $discount > (float) $promo->maximum_discount_amount) {
                $discount = (float) $promo->maximum_discount_amount;
            }
        } else {
            $discount = (float) $promo->discount_value;
        }

        $discount = round(min(max($discount, 0), $subtotal));

        return [
            'ok'       => true,
            'discount' => $discount,
            'code'     => $code,
            'message'  => 'ছাড় প্রযোজ্য হয়েছে — ৳' . $discount,
            'status'   => 200,
        ];
    }

    /** Discount for an order; invalid / missing codes simply give 0. */
    public static function discountFor(?string $rawCode, float $subtotal): float
    {
        if (!$rawCode) {
            return 0;
        }

        $result = self::evaluate($rawCode, $subtotal);

        return $result['ok'] ? $result['discount'] : 0;
    }

    private static function fail(string $message, int $status): array
    {
        return ['ok' => false, 'discount' => 0, 'code' => null, 'message' => $message, 'status' => $status];
    }
}
