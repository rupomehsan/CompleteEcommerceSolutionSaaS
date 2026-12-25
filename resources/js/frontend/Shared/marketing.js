// Storefront marketing runtime, shared by all three themes (Single product, Multi product, Business).
// Started once from app.js. It
//   1. remembers where the visitor came from (utm_*, fbclid, gclid, ttclid, referrer, landing page),
//   2. loads the shop's pixels and tags from /api/v1/public/marketing-config,
//   3. adds that attribution to every place-order request and fires "Purchase" (event id = order number,
//      the same id the server sends to the Conversions API, so Facebook counts it once),
//   4. saves a lead when a visitor types a phone number but has not ordered yet,
//   5. shows the WhatsApp / Messenger / call buttons.
// A shop with no marketing settings loads nothing.

const KEY = "mk_attr";
const PARAMS = ["utm_source", "utm_medium", "utm_campaign", "utm_content", "utm_term", "fbclid", "gclid", "ttclid"];
let cfg = {};
let started = false;
let resolveReady;
const readyP = new Promise((r) => (resolveReady = r));
/** Run an event once the shop pixels are loaded (events before that are not lost). */
export const trackWhenReady = (event, d, id) => readyP.then(() => track(event, d, id));

const cookie = (n) => (document.cookie.match(new RegExp("(?:^|; )" + n + "=([^;]*)")) || [])[1] || "";

function captureAttribution() {
    let saved = {};
    try { saved = JSON.parse(sessionStorage.getItem(KEY) || "{}"); } catch { /* ignore */ }
    const q = new URLSearchParams(location.search);
    const fresh = PARAMS.some((p) => q.get(p));
    if (fresh || !saved.landing_page) {
        saved = {};
        PARAMS.forEach((p) => q.get(p) && (saved[p] = q.get(p)));
        saved.landing_page = location.href.split("#")[0].slice(0, 480);
        if (document.referrer && !document.referrer.startsWith(location.origin)) saved.referrer = document.referrer.slice(0, 480);
        if (!saved.utm_source && saved.fbclid) saved.utm_source = "facebook";
        if (!saved.utm_source && saved.gclid) saved.utm_source = "google";
        if (!saved.utm_source && saved.ttclid) saved.utm_source = "tiktok";
        if (!saved.utm_source && saved.referrer) { try { saved.utm_source = new URL(saved.referrer).hostname.replace(/^www\./, ""); } catch { /* ignore */ } }
        try { sessionStorage.setItem(KEY, JSON.stringify(saved)); } catch { /* ignore */ }
    }
    return saved;
}

export function attribution() {
    let a = {};
    try { a = JSON.parse(sessionStorage.getItem(KEY) || "{}"); } catch { /* ignore */ }
    return { ...a, fbp: cookie("_fbp") || undefined, fbc: cookie("_fbc") || (a.fbclid ? `fb.1.${Date.now()}.${a.fbclid}` : undefined) };
}

function addScript(src, attrs = {}) {
    const s = document.createElement("script");
    s.async = true; s.src = src;
    Object.entries(attrs).forEach(([k, v]) => s.setAttribute(k, v));
    document.head.appendChild(s);
}

function runSnippet(html, where) {
    // inject <script> tags from the merchant's custom code so they actually execute
    const box = document.createElement("div");
    box.innerHTML = html;
    box.childNodes.forEach((n) => {
        if (n.nodeName === "SCRIPT") {
            const s = document.createElement("script");
            [...n.attributes].forEach((a) => s.setAttribute(a.name, a.value));
            s.text = n.textContent;
            where.appendChild(s);
        } else where.appendChild(n.cloneNode(true));
    });
}

function initPixels(c) {
    const w = window;
    if (/^\d{6,20}$/.test(c.facebook_pixel_id || "") && !w.fbq) {
        const f = function () { f.callMethod ? f.callMethod.apply(f, arguments) : f.queue.push(arguments); };
        f.push = f; f.loaded = true; f.version = "2.0"; f.queue = []; w.fbq = f; w._fbq = f;
        addScript("https://connect.facebook.net/en_US/fbevents.js");
        w.fbq("init", c.facebook_pixel_id);
        w.fbq("track", "PageView");
    }
    if (c.tiktok_pixel_id && /^[A-Z0-9]{8,30}$/i.test(c.tiktok_pixel_id) && !w.ttq) {
        const t = (w.ttq = []);
        ["page", "track", "identify"].forEach((m) => (t[m] = (...a) => t.push([m, ...a])));
        addScript("https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=" + c.tiktok_pixel_id + "&lib=ttq");
        t.push(["page"]);
    }
    w.dataLayer = w.dataLayer || [];
    if (/^GTM-[A-Z0-9]+$/.test(c.gtm_id || "")) {
        w.dataLayer.push({ "gtm.start": Date.now(), event: "gtm.js" });
        addScript("https://www.googletagmanager.com/gtm.js?id=" + c.gtm_id);
    }
    const gids = [c.google_analytics_id, c.google_ads_id].filter((x) => /^(G|AW)-[A-Z0-9]+$/.test(x || ""));
    if (gids.length) {
        w.gtag = function () { w.dataLayer.push(arguments); };
        addScript("https://www.googletagmanager.com/gtag/js?id=" + gids[0]);
        w.gtag("js", new Date());
        gids.forEach((g) => w.gtag("config", g));
    }
    if (/^\d{6,20}$/.test(c.pinterest_tag_id || "") && !w.pintrk) {
        w.pintrk = function () { w.pintrk.queue.push([].slice.call(arguments)); }; w.pintrk.queue = [];
        addScript("https://s.pinimg.com/ct/core.js");
        w.pintrk("load", c.pinterest_tag_id); w.pintrk("page");
    }
    if (/^[a-z0-9-]{8,50}$/i.test(c.snapchat_pixel_id || "") && !w.snaptr) {
        w.snaptr = function () { w.snaptr.queue.push(arguments); }; w.snaptr.queue = [];
        addScript("https://sc-static.net/scevent.min.js");
        w.snaptr("init", c.snapchat_pixel_id); w.snaptr("track", "PAGE_VIEW");
    }
    if (c.fb_domain_verification) {
        const m = document.createElement("meta");
        m.name = "facebook-domain-verification"; m.content = c.fb_domain_verification;
        document.head.appendChild(m);
    }
    if (c.og_image) {
        const m = document.createElement("meta");
        m.setAttribute("property", "og:image"); m.content = c.og_image;
        document.head.appendChild(m);
    }
    if (c.head_script) runSnippet(c.head_script, document.head);
    if (c.body_script) runSnippet(c.body_script, document.body);
}

/** Send one event to every pixel the shop has. */
export function track(event, d = {}, eventId) {
    const w = window;
    const cur = d.currency || "BDT";
    const base = { currency: cur, value: d.value, content_ids: d.content_ids, content_type: "product", num_items: d.num_items };
    w.fbq && w.fbq("track", event, base, eventId ? { eventID: eventId } : undefined);
    const tt = { Purchase: "CompletePayment", InitiateCheckout: "InitiateCheckout", ViewContent: "ViewContent", AddToCart: "AddToCart" }[event] || event;
    w.ttq && w.ttq.push(["track", tt, { ...base, contents: (d.content_ids || []).map((id) => ({ content_id: id })) }, ...(eventId ? [{ event_id: eventId }] : [])]);
    const ga = { Purchase: "purchase", InitiateCheckout: "begin_checkout", ViewContent: "view_item", AddToCart: "add_to_cart" }[event];
    if (w.gtag && ga) w.gtag("event", ga, { value: d.value, currency: cur, transaction_id: eventId });
    if (w.gtag && event === "Purchase" && cfg.google_ads_id && cfg.google_ads_label) {
        w.gtag("event", "conversion", { send_to: cfg.google_ads_id + "/" + cfg.google_ads_label, value: d.value, currency: cur, transaction_id: eventId });
    }
    if (w.dataLayer && ga) w.dataLayer.push({ event: ga, value: d.value, currency: cur, transaction_id: eventId });
    w.pintrk && w.pintrk("track", event === "Purchase" ? "checkout" : event === "AddToCart" ? "addtocart" : "pagevisit", { value: d.value, currency: cur, order_id: eventId });
    w.snaptr && w.snaptr("track", { Purchase: "PURCHASE", AddToCart: "ADD_CART", ViewContent: "VIEW_CONTENT", InitiateCheckout: "START_CHECKOUT" }[event] || event, { price: d.value, currency: cur, transaction_id: eventId });
}

function hookOrders() {
    const orig = window.fetch.bind(window);
    window.fetch = async (input, init) => {
        const url = typeof input === "string" ? input : input?.url || "";
        const isOrder = /\/api\/v1\/public\/place-order/.test(url) && init?.method === "POST" && typeof init.body === "string";
        let items = [];
        if (isOrder) {
            try {
                const body = JSON.parse(init.body);
                items = (body.items || []).map((i) => String(i.product_id));
                init = { ...init, body: JSON.stringify({ ...body, attribution: attribution() }) };
            } catch { /* send as is */ }
        }
        const res = await orig(input, init);
        if (isOrder && res.ok) {
            res.clone().json().then((d) => {
                if (d?.status === "success") track("Purchase", { value: Number(d.total_amount), content_ids: items, num_items: items.length }, d.order_number);
            }).catch(() => {});
        }
        return res;
    };
}

function hookLeads() {
    if (cfg.capture_leads === false || cfg.capture_leads === "0") return;
    let sent = "";
    document.addEventListener("change", (e) => {
        const el = e.target;
        if (!(el instanceof HTMLInputElement) || !(el.type === "tel" || /phone|mobile/i.test(el.name + el.id))) return;
        const phone = el.value.trim();
        if (phone.replace(/\D/g, "").length < 10 || phone === sent) return;
        sent = phone;
        const nameEl = el.form?.querySelector('input[name*="name" i], input[id*="name" i]');
        fetch("/api/v1/public/lead", {
            method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" },
            body: JSON.stringify({ phone, name: nameEl?.value || null, attribution: attribution() }), keepalive: true,
        }).catch(() => {});
    }, true);
}

function showButtons(c) {
    const items = [];
    const wa = (c.whatsapp_number || "").replace(/\D/g, "");
    // the Business (Pro) theme has its own WhatsApp button
    if (wa && !document.querySelector("[data-wa-float]")) items.push({ key: "whatsapp", href: `https://wa.me/${wa}?text=${encodeURIComponent(c.whatsapp_message || "")}`, icon: "fa-brands fa-whatsapp", bg: "#25D366", label: "WhatsApp" });
    if (c.messenger_page) items.push({ href: `https://m.me/${String(c.messenger_page).replace(/^.*(facebook\.com|m\.me)\//, "").replace(/\/$/, "")}`, icon: "fa-brands fa-facebook-messenger", bg: "#0084FF", label: "Messenger" });
    const call = (c.call_number || "").replace(/[^\d+]/g, "");
    if (call) items.push({ href: `tel:${call}`, icon: "fa-solid fa-phone", bg: "#16a34a", label: "Call" });
    if (!items.length || c.chat_buttons === false || c.chat_buttons === "0") return;
    const box = document.createElement("div");
    box.id = "mk-float";
    box.style.cssText = "position:fixed;right:14px;bottom:84px;z-index:2147483000;display:flex;flex-direction:column;gap:10px";
    items.forEach((i) => {
        const a = document.createElement("a");
        if (i.key) a.dataset.mk = i.key;
        a.href = i.href; a.target = "_blank"; a.rel = "noopener"; a.setAttribute("aria-label", i.label);
        a.style.cssText = `width:50px;height:50px;border-radius:50%;background:${i.bg};color:#fff;display:flex;align-items:center;justify-content:center;font-size:24px;box-shadow:0 4px 14px rgba(0,0,0,.25);text-decoration:none`;
        a.innerHTML = `<i class="${i.icon}"></i>`;
        a.addEventListener("click", () => track("Contact", {}));
        box.appendChild(a);
    });
    document.body.appendChild(box);
}

export async function startMarketing() {
    if (started) return;
    started = true;
    captureAttribution();
    hookOrders();
    try {
        const res = await fetch("/api/v1/public/marketing-config", { headers: { Accept: "application/json" } });
        if (!res.ok) return resolveReady();
        cfg = (await res.json()).data || {};
    } catch { return resolveReady(); }
    initPixels(cfg);
    hookLeads();
    showButtons(cfg);
    window.__mk = { track, attribution, config: cfg };
    resolveReady();
}
