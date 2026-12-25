import moment from "moment";
import axios from "axios";
import { is_framed } from "../utils/context.js";
window.axios = axios;
window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

// window.axios.defaults.headers.common["Authorization"] = `Bearer ${window.localStorage?.token}`;
axios.defaults.baseURL = location.origin + "/api/v1/";

/*
 * Saves API calls: every GET the admin panel makes (tables, forms, drop-downs, dashboard) is kept in memory for a while, so
 * visiting the same page again does not call the API again; the same GET asked twice at once is fetched once.
 *  - Any write (POST/PUT/PATCH/DELETE), successful or not, empties the cache, so a page never lags behind your own change.
 *  - The key holds the login token, so another user on the same browser never gets it; a failed call is never kept.
 *  - Lifetime: 60 s; 15 s for data that other people change all the time (orders, leads, reports); 2 min for "get all" drop-downs;
 *    billing / auth / onboarding calls are never kept.
 *  - Opt out of one call with axios.get(url, { noCache: true }); window.clear_api_cache() empties it by hand.
 * The server has its own per-shop cache (App\\Support\\ShopCache), so this only spares the round trip.
 */
const CACHE_TTL_MS = 60000;
const CACHE_TTL_LIVE_MS = 15000;
const CACHE_TTL_LOOKUP_MS = 120000;
const CACHE_MAX_ENTRIES = 150;
const CACHE_NEVER = /^(saas\/(billing|onboarding|domains)|check_user|auth_check|login|logout|otp|token|refresh)/;
const CACHE_LIVE = /^(orders|order-|leads|carts|marketing\/(leads|report)|notifications?)/;
const apiCache = new Map();
const baseAdapter = axios.getAdapter(axios.defaults.adapter);
window.clear_api_cache = () => apiCache.clear();

/** How long a GET may be reused, or 0 for "never". */
function cacheLifetime(config, uri) {
    if (config.noCache || (config.responseType && config.responseType !== "json")) return 0;

    const path = String(config.url || "").replace(/^.*\/api\/v1\//, "").replace(/^\//, "").split("?")[0];
    if (CACHE_NEVER.test(path)) return 0;
    if (CACHE_LIVE.test(path)) return CACHE_TTL_LIVE_MS;

    return /[?&]get_all=1(&|$)/.test(uri) ? CACHE_TTL_LOOKUP_MS : CACHE_TTL_MS;
}

axios.defaults.adapter = async function cachedAdapter(config) {
    if ((config.method || "get").toLowerCase() !== "get") {
        apiCache.clear();
        try {
            return await baseAdapter(config);
        } finally {
            apiCache.clear();
        }
    }

    const uri = axios.getUri(config);
    const ttl = cacheLifetime(config, uri);
    if (!ttl) return baseAdapter(config);

    const key = (config.headers?.get?.("Authorization") || "") + " " + uri;
    const hit = apiCache.get(key);

    if (hit && Date.now() - hit.at < hit.ttl) {
        const res = await hit.snapshot;
        return { ...res, data: typeof res.data === "string" ? res.data : structuredClone(res.data), config };
    }

    const promise = baseAdapter(config);
    // a private copy taken before the caller can change the data (axios parses the body after the adapter returns)
    const snapshot = promise.then((res) => ({ ...res, data: typeof res.data === "string" ? res.data : structuredClone(res.data) }));
    if (apiCache.size >= CACHE_MAX_ENTRIES) apiCache.delete(apiCache.keys().next().value);   // oldest out
    apiCache.set(key, { at: Date.now(), ttl, snapshot });
    snapshot.catch(() => apiCache.delete(key));

    return promise;
};

async function setToken(config = {}) {
    config.headers.set('Authorization', `Bearer ${localStorage.getItem('auth_token')}`);

    // Header package select (local development only; the server ignores it elsewhere)
    const packagePreview = is_framed ? null : localStorage.getItem('package_preview');
    if (packagePreview) config.headers.set('X-Package-Preview', packagePreview);
}

axios.interceptors.request.use(
    async function (config) {
        await setToken(config);

        $(".loader_body").addClass("active");
        $(".loader_body").css({ top: $(".main_content").scrollTop() });
        $("#backend_body .main_content").css({ overflowY: "hidden !mportant" });
        $("form button").prop("disabled", true);
        window.Pace?.restart?.();
        window.count_left_time_sec = 1;
        sessionStorage.setItem(
            "last_time",
            moment().format("DD/MM/YYYY HH:mm:ss")
        );
        localStorage.setItem("last_time", new moment());
        return {
            ...config,
            // onUploadProgress,
            // onDownloadProgress,
        };
    },
    function (error) {
        // Do something with request error
        console.log("request error");
        return Promise.reject(error);
    }
);

window.remove_form_action_classes = function () {
    $(".loader_body").removeClass("active");
    $("input,select,textarea").removeClass("border-warning");
    // Custom component wrappers use their own border-warning CSS
    $(".ss-wrapper, .mc-wrapper").removeClass("border-warning");
    $("form button").prop("disabled", false);
    $(`.error.text-warning`).remove();
};


// window.errorReset = function (event) {
//     console.log(event.target)
// }

function errorReset(event) {
    console.log(event.target)
}

window.render_form_errors = function (object, selector = "name") {
    for (const key in object) {
        if (Object.hasOwnProperty.call(object, key)) {
            const element = object[key];
            let el = document.querySelector(`input[${selector}="${key}"]`);
            let txarea = document.querySelector(`textarea[${selector}="${key}"]`);
            if (!el) {
                el = document.getElementById(`${key}`);
            }
            if (txarea) {
                el = document.querySelector(`textarea[${selector}="${key}"]`);
            }

            if (el) {
                // Custom wrappers (SelectInput = .ss-wrapper, MultiChipInput = .mc-wrapper)
                // serialise via hidden inputs — apply the error border to the visible wrapper div.
                const ssWrapper = el.closest('.ss-wrapper');
                const mcWrapper = el.closest('.mc-wrapper');

                if (ssWrapper) {
                    ssWrapper.classList.add('border-warning');
                    $(`<div class="error text-warning">${element[0]}</div>`).insertAfter(ssWrapper);
                } else if (mcWrapper) {
                    mcWrapper.classList.add('border-warning');
                    $(`<div class="error text-warning">${element[0]}</div>`).insertAfter(mcWrapper);
                } else {
                    $(`<div class="error text-warning">${element[0]}</div>`).insertAfter(el);
                    el.classList.add("border-warning");
                }
            }
        }
    }
};

window.axios.interceptors.response.use(
    (response) => {
        remove_form_action_classes();
        return response;
    },
    (error) => {
        remove_form_action_classes();
        let object = error.response?.data?.errors;
        render_form_errors(object);

        const status = error.response?.status;
        const data = error.response?.data;

        // Handle connection/network errors
        if (!error.response) {
            window.s_error("Network error! Please check your internet connection.");
            return Promise.reject(error);
        }

        // Handle 404 errors
        if (status === 404) {
            const message = data?.message || "Resource not found (404)";
            window.s_error(message);
            return Promise.reject(error);
        }

        // Handle 401 Unauthorized
        if (status === 401) {
            const message = data?.message || "Unauthorized! Please login again.";
            window.s_error(message);
            window.clear_session?.();
            return Promise.reject(error);
        }

        // SaaS: subscription inactive → billing page
        if (status === 402) {
            window.s_error(data?.message || "সাবস্ক্রিপশন বন্ধ আছে। বিলিং পেজ থেকে পেমেন্ট করুন।");
            if (!location.hash.startsWith("#/billing")) location.hash = "#/billing";
            return Promise.reject(error);
        }

        // SaaS: plan limit / feature not in plan → explain and offer the upgrade
        const saasCode = data?.code ?? data?.data?.code;
        if (status === 403 && (saasCode === "plan_limit" || saasCode === "plan_feature")) {
            window.s_warning((data?.message || "আপনার প্ল্যানের সীমা শেষ।") + " (বিলিং পেজ থেকে আপগ্রেড করুন)");
            return Promise.reject(error);
        }

        // Handle 403 Forbidden
        if (status === 403) {
            const message = data?.message || "Forbidden! You don't have permission.";
            window.s_error(message);
            return Promise.reject(error);
        }

        // Handle validation errors (422)
        if (status === 422) {
            const message = data?.message || "Validation failed! Please check your input.";
            window.s_error(message);
            return Promise.reject(error);
        }

        // Handle server errors (5xx)
        if (status >= 500) {
            const message = data?.message || "Server error! Please try again later.";
            window.s_error(message);
            return Promise.reject(error);
        }

        // Handle response with message
        if (data?.message) {
            if (data.status === "server_error") {
                window.s_warning(data.message);
            } else if (data.status === "error") {
                window.s_error(data.message);
            } else {
                window.s_error(data.message);
            }
            return Promise.reject(error);
        }

        // Fallback error message
        const fallbackMessage = `Error ${status}: ${error.message}`;
        window.s_error(fallbackMessage);

        return Promise.reject(error);
    }
);


