// Tiny gettext-style i18n for the public storefront.
//
// The Bangla sentence IS the key. `bn` returns it as-is; `en` looks it up in
// the dictionary registered with addMessages("en", {...}) and falls back to
// the key itself, so a missing translation never shows an empty label.
//   t("{n}টি পণ্য", { n: 5 })                          -> "5টি পণ্য" / "5 products"
//   t("{n} product|{n} products", { n }) (English only) -> plural by n === 1
import { ref } from "vue";

export const LOCALES = [
    { code: "en", label: "EN", name: "English" },
    { code: "bn", label: "বাং", name: "বাংলা" },
];
const CODES = LOCALES.map((l) => l.code);
const FALLBACK = "bn";

const messages = { en: {}, bn: {} };
const isBrowser = typeof document !== "undefined";

function readCookie() {
    if (!isBrowser) return null;
    const m = document.cookie.match(/(?:^|;\s*)lang=([a-z]{2})/);
    return m ? m[1] : null;
}

function initial() {
    const saved = readCookie() || (isBrowser ? safeStorage() : null);
    return CODES.includes(saved) ? saved : null;
}

function safeStorage() {
    try {
        return localStorage.getItem("lang");
    } catch {
        return null;
    }
}

export const locale = ref(initial() || FALLBACK);
let chosen = !!initial();

function persist(code) {
    if (!isBrowser) return;
    document.cookie = `lang=${code}; path=/; max-age=31536000; SameSite=Lax`;
    try {
        localStorage.setItem("lang", code);
    } catch {
        /* private mode */
    }
    document.documentElement.lang = code;
}

export function setLocale(code) {
    if (!CODES.includes(code)) return;
    locale.value = code;
    chosen = true;
    persist(code);
}

/** Apply the shop's default language, but only if the visitor never chose one. */
export function useShopDefault(code) {
    if (!chosen && CODES.includes(code)) {
        locale.value = code;
        if (isBrowser) document.documentElement.lang = code;
    }
}

export function addMessages(code, dict) {
    messages[code] = { ...(messages[code] || {}), ...dict };
}

export function t(key, params) {
    if (key === null || key === undefined) return "";
    let out = locale.value === FALLBACK ? key : messages[locale.value]?.[key] ?? key;

    if (out.includes("|") && params && "n" in params) {
        const forms = out.split("|");
        if (forms.length === 2) out = Number(params.n) === 1 ? forms[0] : forms[1];
    }
    if (params) out = out.replace(/\{(\w+)\}/g, (m, k) => (k in params ? params[k] : m));
    return out;
}

/** Digits for display: Bangla digits in bn only when asked; we keep Latin everywhere for prices. */
export function localeDate(value, opts = { day: "numeric", month: "short", year: "numeric" }) {
    if (!value) return "";
    const d = new Date(value);
    if (isNaN(d)) return "";
    return d.toLocaleDateString(locale.value === "bn" ? "bn-BD" : "en-GB", opts);
}

export default {
    install(app) {
        app.config.globalProperties.$t = t;
        app.config.globalProperties.$locale = locale;
        app.provide("i18n", { t, locale, setLocale });
        if (isBrowser) document.documentElement.lang = locale.value;
    },
};
