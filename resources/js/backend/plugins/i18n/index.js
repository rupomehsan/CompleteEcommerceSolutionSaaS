// Admin panel languages: English (default) and Bangla.
//
// The admin has ~470 screens, so instead of wrapping every string the text the browser shows is translated
// at the DOM: a MutationObserver turns known phrases into the chosen language and remembers the original,
// so switching back (or a Vue re-render with new text) always starts from the real source text.
//
//  - phrases.js     [English, Bangla] pairs. English -> Bangla is an exact match; Bangla -> English also replaces
//                   fragments, because some Bangla screens put a number or a date inside the sentence.
//  - rules.js       sentences with numbers/names ("Showing 1–10 of 50") and "Enter …" / "Select …" form labels.
//  - A phrase that is not known stays as it is: the admin never shows an empty label.
//  - Add a screen's text by adding its pair to phrases.js. Data typed by users is not touched
//    (inputs, textareas, rich-text editors, <code>/<pre>, anything inside [translate="no"] or .notranslate).
import { ref } from "vue";
import PHRASES from "./phrases.js";
import { translateRule } from "./rules.js";

export const LOCALES = [
  { code: "en", label: "EN", name: "English" },
  { code: "bn", label: "বাং", name: "বাংলা" },
];
const KEY = "admin_lang";
const BANGLA = /[\u0980-\u09F1]/; // not ৳ (U+09F3): it is also used in English text
const ATTRS = ["placeholder", "title", "aria-label", "alt"];

const toBn = new Map();
const toEn = new Map();
for (const [en, bn] of PHRASES) {
  if (en && bn) {
    if (!toBn.has(en)) toBn.set(en, bn); // first pair wins for English sources
    toEn.set(bn, en); // last pair wins for Bangla sources (the Bangla screens come last)
  }
}
const toBnLower = new Map();
for (const [en, bn] of toBn) if (!toBnLower.has(en.toLowerCase())) toBnLower.set(en.toLowerCase(), bn);
// Bangla text can also be user content ("সর্বস্বত্ব সংরক্ষিত", a Bangla product name), so on ordinary screens only
// phrase-like pieces (two words or more, or 10+ letters) are replaced inside a sentence. The screens that are
// written in Bangla (billing, onboarding, domains, landing-page editor, invoice) may replace every piece.
// Longest first, so a long sentence wins over the words inside it.
const allFragments = [...toEn.keys()].sort((a, b) => b.length - a.length);
const phraseFragments = allFragments.filter((k) => /\s/.test(k) || k.length >= 10);
const BANGLA_SCREENS = /^#\/(billing|onboarding|domains|upgrade|saas|website-content-management|order\/details)/;
const fragmentsNow = () => (BANGLA_SCREENS.test(location.hash) ? allFragments : phraseFragments);

function saved() {
  try {
    const v = localStorage.getItem(KEY);
    return v === "bn" ? "bn" : "en";
  } catch {
    return "en";
  }
}

export const locale = ref(saved());

// replace `bn` only where it stands on its own (not in the middle of a longer Bangla word: "প্ল্যান" inside "প্ল্যানে")
function replaceWhole(s, bn, en) {
  let out = "";
  let i = 0;
  for (let at = s.indexOf(bn); at !== -1; at = s.indexOf(bn, i)) {
    const end = at + bn.length;
    const inWord = (BANGLA.test(s[at - 1] ?? "") && BANGLA.test(bn[0])) || (BANGLA.test(s[end] ?? "") && BANGLA.test(bn[bn.length - 1]));
    out += s.slice(i, at) + (inWord ? bn : en);
    i = end;
  }
  return out + s.slice(i);
}

/** Translate one phrase from its original text into the locale. Unknown text comes back unchanged. */
export function translate(source, target = locale.value) {
  const text = String(source ?? "");
  const trimmed = text.trim();
  if (!trimmed) return text;
  const lead = text.slice(0, text.indexOf(trimmed));
  const tail = text.slice(lead.length + trimmed.length);
  let out = trimmed;

  if (target === "bn") {
    if (BANGLA.test(trimmed)) return text; // already Bangla
    out = toBn.get(trimmed) ?? toBnLower.get(trimmed.toLowerCase().replace(/_/g, " ")) ?? translateRule(trimmed, toBn) ?? trimmed;
  } else if (BANGLA.test(trimmed)) {
    out = toEn.get(trimmed) ?? fragmentsNow().reduce((s, bn) => (s.includes(bn) ? replaceWhole(s, bn, toEn.get(bn)) : s), trimmed);
  }

  return out === trimmed ? text : lead + out + tail;
}

/** t("Save changes") for code that builds text in a script. */
export const t = (key, params) => {
  let out = translate(key);
  if (params) out = out.replace(/\{(\w+)\}/g, (m, k) => (k in params ? params[k] : m));
  return out;
};

/* ───────────────────────────── DOM translation ───────────────────────────── */

const SKIP = "script,style,textarea,input,select option[hidden],code,pre,[translate=no],.notranslate,.note-editor,.note-editable,.ql-editor";
let observer = null;
let queue = new Set();
let scheduled = false;

const SKIP_ATTR = "script,style,code,pre,[translate=no],.notranslate,.note-editor,.note-editable,.ql-editor";
const skipped = (el) => !el || (el.closest && el.closest(SKIP));

function fixText(node) {
  const el = node.parentElement;
  if (skipped(el)) return;
  const mark = node.__i18n;
  // our own write is not a new source text
  const source = mark && node.nodeValue === mark.shown ? mark.source : node.nodeValue;
  const shown = translate(source);
  if (shown !== node.nodeValue) {
    node.__i18n = { source, shown };
    node.nodeValue = shown;
  } else if (mark && shown === source) {
    node.__i18n = undefined;
  }
}

function fixAttrs(el) {
  if (!el || (el.closest && el.closest(SKIP_ATTR))) return;
  for (const name of ATTRS) {
    if (!el.hasAttribute?.(name)) continue;
    const store = (el.__i18na ||= {});
    const mark = store[name];
    const now = el.getAttribute(name);
    const source = mark && now === mark.shown ? mark.source : now;
    const shown = translate(source);
    if (shown !== now) {
      store[name] = { source, shown };
      el.setAttribute(name, shown);
    } else if (mark && shown === source) {
      delete store[name];
    }
  }
}

function walk(root) {
  if (!root) return;
  if (root.nodeType === 3) return fixText(root);
  if (root.nodeType !== 1) return;
  if (skipped(root) && !root.matches?.("input[placeholder],textarea[placeholder]")) return;
  fixAttrs(root);
  fixInputs(root);
  const tree = document.createTreeWalker(root, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT);
  for (let n = tree.nextNode(); n; n = tree.nextNode()) {
    if (n.nodeType === 3) fixText(n);
    else {
      fixAttrs(n);
      fixInputs(n);
    }
  }
}

// placeholders live on inputs/textareas, which are otherwise skipped
function fixInputs(el) {
  if (!el.matches?.("input[placeholder],textarea[placeholder]") || el.closest("[translate=no],.notranslate")) return;
  const store = (el.__i18na ||= {});
  const mark = store.placeholder;
  const now = el.getAttribute("placeholder");
  const source = mark && now === mark.shown ? mark.source : now;
  const shown = translate(source);
  if (shown !== now) {
    store.placeholder = { source, shown };
    el.setAttribute("placeholder", shown);
  }
}

function flush() {
  scheduled = false;
  const nodes = queue;
  queue = new Set();
  for (const n of nodes) if (n.isConnected) walk(n);
}

function enqueue(node) {
  queue.add(node);
  if (!scheduled) {
    scheduled = true;
    requestAnimationFrame(flush);
  }
}

function start() {
  if (observer || typeof MutationObserver === "undefined") return;
  observer = new MutationObserver((records) => {
    for (const r of records) {
      if (r.type === "childList") r.addedNodes.forEach((n) => enqueue(n));
      else if (r.type === "characterData") enqueue(r.target);
      else if (r.type === "attributes") enqueue(r.target);
    }
  });
  observer.observe(document.body, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ATTRS });
}

export function setLocale(code) {
  if (code !== "en" && code !== "bn") return;
  locale.value = code;
  try {
    localStorage.setItem(KEY, code);
  } catch {
    /* private mode */
  }
  document.documentElement.lang = code;
  document.body && walk(document.body);
  window.dispatchEvent(new CustomEvent("admin-locale", { detail: code }));
}

export default {
  install(app) {
    app.config.globalProperties.$t = t;
    app.config.globalProperties.$locale = locale;
    document.documentElement.lang = locale.value;
    const boot = () => {
      start();
      walk(document.body);
    };
    // the first render happens after install(): translate once the app is on the page
    if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
    else boot();
  },
};
