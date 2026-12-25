<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * One place for the shop's read cache (storefront pages, header/footer data, admin look-up lists).
 *
 * - Every key carries the shop id (tenant_key) AND the shop's current "version", so one shop's data can
 *   never be served to another shop, and a shop's whole cache is dropped at once by bump() (no cache tags,
 *   no key lists: it works the same on the file, database and Redis drivers, so moving to Redis later
 *   needs only the .env change).
 * - Values are stored as plain arrays (what the JSON response would contain anyway), never as models.
 * - Only shop-wide data goes in here. Anything that depends on who is looking (cart, account, wishlist,
 *   permissions) must not be cached.
 * - Switched off outside a shop (central domain) and with config('cache.shop_enabled') = false.
 */
class ShopCache
{
    public static function enabled(): bool
    {
        return (bool) config('cache.shop_enabled', true) && tenancy()->check();
    }

    /** Cache $make() for $ttl seconds under $name (plus $vary, e.g. a slug or page number). Always returns plain arrays/scalars. */
    public static function remember(string $name, int $ttl, Closure $make, array $vary = []): mixed
    {
        if (!self::enabled()) {
            return self::plain($make());
        }

        $key = tenant_key('sc:' . self::version() . ':' . $name . ($vary ? ':' . md5(json_encode($vary)) : ''));

        // wrapped in an array so a cached null/false is still a hit
        $hit = Cache::get($key);
        if (is_array($hit) && array_key_exists('v', $hit)) {
            return $hit['v'];
        }

        $value = $make();

        // a failed answer (once()) is handed back but not kept
        if ($value instanceof Uncached) {
            return self::plain($value->value);
        }

        $value = self::plain($value);
        Cache::put($key, ['v' => $value], $ttl);

        return $value;
    }

    /**
     * A public (no login) JSON answer that is the same for everybody. Only successful answers to plain queries are kept;
     * everything else is computed as before.
     */
    public static function response(string $name, Closure $make, int $ttl = 600): mixed
    {
        if (!self::enabled() || !self::plainQuery()) {
            return $make();
        }

        return self::answer($name, $make, $ttl, []);
    }

    /**
     * The answer of a module's "get all" list (admin tables, drop-downs, public lists), GET only. It is called from inside the
     * action, i.e. after the route's auth and permission middleware, so nobody gets a list they may not see; the cache key
     * holds the whole query string (search, page, sort …). A visitor without a login only gets the plain-query cache.
     */
    public static function list(string $class, Closure $make, int $ttl = 120): mixed
    {
        if (!self::enabled() || request()->method() !== 'GET' || strlen((string) request()->getQueryString()) > 600) {
            return $make();
        }

        $signedIn = auth('api')->check();
        if (!$signedIn && !self::plainQuery()) {
            return $make();
        }

        return self::answer('list:' . $class, $make, $ttl, ['signed_in' => $signedIn]);
    }

    private static function answer(string $name, Closure $make, int $ttl, array $vary): mixed
    {
        $query = request()->query();
        ksort($query);

        $held = self::remember($name, $ttl, function () use ($make) {
            $r    = $make();
            $body = $r instanceof \Illuminate\Http\JsonResponse ? $r->getData(true) : ($r instanceof \Illuminate\Http\Response ? $r->getOriginalContent() : null);
            $out  = ['code' => $r->getStatusCode(), 'body' => $body];

            return $r->getStatusCode() === 200 && $body !== null ? $out : self::once($out);
        }, $vary + $query);

        return $held['body'] === null ? $make() : response($held['body'], $held['code']);
    }

    /** Return this from the closure of remember() for a result that must not be stored (an error). */
    public static function once(mixed $value): Uncached
    {
        return new Uncached($value);
    }

    /**
     * Public (no login) list endpoints take free query strings; only a small, plain set of them is cached so
     * a visitor cannot fill the cache with endless variations (search text, huge limits, odd columns).
     */
    public static function plainQuery(): bool
    {
        foreach (request()->query() as $key => $value) {
            if (!in_array($key, ['get_all', 'limit', 'status', 'sort_by_col', 'sort_type', 'page'], true)
                || !is_scalar($value) || !preg_match('/^[A-Za-z0-9_]{0,40}$/', (string) $value)) {
                return false;
            }
        }

        return (int) request()->query('limit', 0) <= 200 && (int) request()->query('page', 1) <= 20;
    }

    /** Throw away everything cached for the current shop. */
    public static function bump(?int $tenantId = null): void
    {
        $tenantId ??= tenancy()->id();
        if (!$tenantId) {
            return;
        }

        $version = Str::random(10);
        Cache::forever(self::versionKey($tenantId), $version);
        self::memo()[$tenantId] = $version;
    }

    /** What the JSON response would contain: models, collections and paginators become arrays. */
    public static function plain(mixed $value): mixed
    {
        return json_decode(json_encode($value), true);
    }

    private static function version(): string
    {
        $id   = tenancy()->id();
        $memo = self::memo();

        return $memo[$id] ??= (string) Cache::rememberForever(self::versionKey($id), fn () => Str::random(10));
    }

    private static function versionKey(int $tenantId): string
    {
        return 't' . $tenantId . ':cache-version';
    }

    /** Versions already read in this request (the container is fresh for every request / test). */
    private static function memo(): \ArrayObject
    {
        app()->singletonIf('shop-cache.memo', fn () => new \ArrayObject());

        return app('shop-cache.memo');
    }
}
