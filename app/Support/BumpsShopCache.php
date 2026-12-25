<?php

namespace App\Support;

/**
 * Put on a model whose rows show up in the cached storefront / admin look-ups: any save, delete or
 * restore drops that shop's cache, even when it happens outside the admin API (customer order, command, import).
 */
trait BumpsShopCache
{
    public static function bootBumpsShopCache(): void
    {
        $bump = static function () {
            ShopCache::bump();
        };

        static::saved($bump);
        static::deleted($bump);
        if (method_exists(static::class, 'restored')) {
            static::restored($bump);
        }
    }
}
