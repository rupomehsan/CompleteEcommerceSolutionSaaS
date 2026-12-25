/*
 * Saves API calls on the storefront: public, same-for-everyone GETs (homepage content, FAQs, delivery areas, marketing
 * config, product / category / testimonial / hero lists, quick view) are kept in memory for a minute, so moving between
 * pages (or opening the same quick view twice) does not call the API again. Identical calls made at once are merged.
 *
 *  - Only a fixed list of public paths is ever kept (PUBLIC below). Anything that depends on who is looking — cart,
 *    account, orders, wishlist, wishlist items, a request that carries a login token — is never kept.
 *  - Page visits of the public shop pages (Inertia: home, shop, category, product, blog) are kept too, so going back to a
 *    page you just saw is instant. Those answers also carry who is signed in, so every non-GET request (login, logout,
 *    profile, order …) empties the cache, and an answer that holds validation errors is never kept.
 *  - Any non-GET request (placing an order, applying a promo code, a lead, a review) empties it.
 *  - Failed answers are never kept; at most 60 entries.
 *  - Opt out of one call with fetch(url, { cache: "no-store" }) or axios.get(url, { noCache: true }).
 *
 * The server has its own per-shop cache (App\Support\ShopCache), so this only spares the round trip.
 */
import axios from "axios";

const TTL_MS = 60000;
const MAX_ENTRIES = 60;
const PUBLIC =
    /^\/(api\/v1\/public\/(homepage-cms|website-settings|faqs|delivery-areas|marketing-config)|api\/v1\/(product-categories|products|testimonials|hero-sections|faqs)|quick\/[^/]+)$/;

/** Shop pages that look the same for every visitor (the signed-in name in the header aside): the rest — cart, checkout, account, wishlist, track — is never kept. */
const PAGES = /^\/(|shop|category\/[^/]+|product\/[^/]+|blog|blog\/[^/]+)$/;

const store = new Map();

function remember(key, ready) {
    if (store.size >= MAX_ENTRIES) store.delete(store.keys().next().value);   // oldest out
    store.set(key, { at: Date.now(), ready });
    ready.catch(() => store.delete(key));
    ready.then((r) => r.ok || store.delete(key)).catch(() => {});
}

const fresh = (entry) => entry && Date.now() - entry.at < TTL_MS;

window.clear_storefront_cache = () => store.clear();

/* ── fetch() ─────────────────────────────────────────────────────────────── */
const nativeFetch = window.fetch.bind(window);

function hasLogin(input, init) {
    const headers = new Headers(init?.headers || (input instanceof Request ? input.headers : undefined));
    return headers.has("Authorization");
}

window.fetch = function cachedFetch(input, init) {
    const method = String(init?.method || (input instanceof Request ? input.method : "GET")).toUpperCase();

    if (method !== "GET") {
        store.clear();
        return nativeFetch(input, init);
    }

    let url;
    try {
        url = new URL(typeof input === "string" ? input : input instanceof URL ? input.href : input.url, location.origin);
    } catch {
        return nativeFetch(input, init);
    }

    if (url.origin !== location.origin || !PUBLIC.test(url.pathname) || init?.cache === "no-store" || hasLogin(input, init)) {
        return nativeFetch(input, init);
    }

    const key = "fetch " + url.pathname + url.search;
    let entry = store.get(key);

    if (!fresh(entry)) {
        const ready = nativeFetch(input, init).then(async (res) => ({
            ok: res.ok,
            status: res.status,
            statusText: res.statusText,
            headers: [...res.headers],
            body: await res.text(),
        }));
        remember(key, ready);
        entry = store.get(key);
    }

    return entry.ready.then((r) => new Response(r.body, { status: r.status, statusText: r.statusText, headers: r.headers }));
};

/* ── axios ───────────────────────────────────────────────────────────────── */
const baseAdapter = axios.getAdapter(axios.defaults.adapter);

axios.defaults.adapter = async function cachedAdapter(config) {
    if ((config.method || "get").toLowerCase() !== "get") {
        store.clear();
        return baseAdapter(config);
    }

    const uri = axios.getUri(config);
    let path;
    try {
        path = new URL(uri, location.origin).pathname;
    } catch {
        return baseAdapter(config);
    }

    if (config.headers?.get?.("X-Inertia")) return inertiaVisit(config, uri, path);

    if (config.noCache || !PUBLIC.test(path) || config.headers?.get?.("Authorization") || (config.responseType && config.responseType !== "json")) {
        return baseAdapter(config);
    }

    const key = "axios " + uri;
    let entry = store.get(key);

    if (!fresh(entry)) {
        // a private copy taken before axios parses the body and the caller can change it
        const ready = baseAdapter(config).then((res) => ({
            ok: res.status >= 200 && res.status < 300,
            res: { ...res, data: typeof res.data === "string" ? res.data : structuredClone(res.data) },
        }));
        remember(key, ready);
        entry = store.get(key);
        const first = await entry.ready;
        return { ...first.res, data: typeof first.res.data === "string" ? first.res.data : structuredClone(first.res.data), config };
    }

    const hit = await entry.ready;
    return { ...hit.res, data: typeof hit.res.data === "string" ? hit.res.data : structuredClone(hit.res.data), config };
};

/** A page visit made by Inertia (it uses this same axios). A full page or a partial reload that asks for some props only is never kept. */
async function inertiaVisit(config, uri, path) {
    const url = new URL(uri, location.origin);
    const plain = url.origin === location.origin
        && PAGES.test(path.replace(/\/+$/, "") || "/")
        && !config.noCache
        && !config.headers.get("X-Inertia-Partial-Data")
        && !config.headers.get("X-Inertia-Partial-Component")
        && !config.headers.get("Authorization")
        && !["q", "min", "max"].some((k) => url.searchParams.has(k));

    if (!plain) return baseAdapter(config);

    const key = "page " + url.pathname + url.search;
    const copy = (res) => ({ ...res, data: typeof res.data === "string" ? res.data : structuredClone(res.data) });
    let entry = store.get(key);

    if (!fresh(entry)) {
        const ready = baseAdapter(config).then((res) => {
            let errors = {};
            try {
                const body = typeof res.data === "string" ? JSON.parse(res.data) : res.data;
                errors = body?.props?.errors || {};
            } catch {
                errors = { parse: true };
            }
            return { ok: res.status === 200 && !!res.headers?.["x-inertia"] && !Object.keys(errors).length, res: copy(res) };
        });
        remember(key, ready);
        entry = store.get(key);
    }

    const got = await entry.ready;

    return { ...copy(got.res), config };
}
