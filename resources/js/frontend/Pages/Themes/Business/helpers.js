// Small helpers shared by the Business (Professional package) storefront.

/** Text colour (black or white) that stays readable on top of a hex background. */
export function inkFor(hex) {
  const m = /^#([0-9a-f]{6})$/i.exec(hex || "");
  if (!m) return "#fff";
  const n = parseInt(m[1], 16);
  const lin = (c) => {
    c /= 255;
    return c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4;
  };
  const luminance = 0.2126 * lin(n >> 16) + 0.7152 * lin((n >> 8) & 255) + 0.0722 * lin(n & 255);
  return luminance > 0.36 ? "#141414" : "#fff";
}

/** Discount in percent, or 0 when there is none. */
export const percentOff = (price, old) => (old && old > price ? Math.round(((old - price) / old) * 100) : 0);

/** Logo / dummy files that ship with the platform are not a shop's own photo. */
const PLACEHOLDER = /(^|\/)(default|dummy|avatar|logo|placeholder|no-image|noimage)\.(png|jpe?g|webp|svg|gif|avif)$/i;
export const isPlaceholder = (path) => !path || PLACEHOLDER.test(String(path));

/** First real image of a list (placeholders skipped), or null. */
export const realImage = (list) => (list || []).find((path) => !isPlaceholder(path)) || null;

/** Plain text of an HTML snippet, cut to `max` characters. */
export function plainText(html, max = 160) {
  const text = String(html || "")
    .replace(/<[^>]*>/g, " ")
    .replace(/&nbsp;/g, " ")
    .replace(/\s+/g, " ")
    .trim();
  return text.length > max ? text.slice(0, max - 1).trimEnd() + "…" : text;
}

/** Id of a YouTube link (watch, share, embed or shorts), or null. */
export function youtubeId(link) {
  const m = /(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|v\/))([\w-]{11})/.exec(link || "");
  return m ? m[1] : null;
}

/** Font Awesome icon that suits a product or category name (Bangla and English words). */
const ICONS = [
  [/shirt|tee\b|polo|panjabi|punjabi|kurti|kurta|dress|saree|sari|borka|burqa|abaya|hijab|পোশাক|শার্ট|পাঞ্জাবি|বোরকা|শাড়ি|জামা|ফ্যাশন|fashion|cloth/i, "fa-shirt"],
  [/shoe|sneaker|boot|sandal|slipper|জুতা|স্যান্ডেল/i, "fa-shoe-prints"],
  [/headphone|earphone|earbud|airpod|হেডফোন|ইয়ারবাড/i, "fa-headphones"],
  [/phone|mobile|smartphone|ফোন|মোবাইল/i, "fa-mobile-screen-button"],
  [/laptop|computer|notebook|pc\b|ল্যাপটপ|কম্পিউটার/i, "fa-laptop"],
  [/watch|clock|ঘড়ি/i, "fa-clock"],
  [/wallet|purse|মানিব্যাগ/i, "fa-wallet"],
  [/backpack|bag|luggage|ব্যাগ/i, "fa-bag-shopping"],
  [/sunglass|glass|eyewear|চশমা/i, "fa-glasses"],
  [/bottle|flask|বোতল/i, "fa-bottle-water"],
  [/yoga|gym|fitness|dumbbell|sport|ব্যায়াম|খেলা/i, "fa-dumbbell"],
  [/mug|cup|coffee|tea\b|কফি|চা\b|মগ/i, "fa-mug-hot"],
  [/pizza|পিৎজা|পিজা/i, "fa-pizza-slice"],
  [/burger|বার্গার/i, "fa-burger"],
  [/food|drink|beverage|snack|rice|juice|fruit|খাবার|পানীয়|ফল/i, "fa-utensils"],
  [/camera|ক্যামেরা/i, "fa-camera"],
  [/book|বই/i, "fa-book"],
  [/perfume|cosmetic|beauty|cream|skin|makeup|আতর|প্রসাধন|সৌন্দর্য/i, "fa-spray-can-sparkles"],
  [/furniture|sofa|chair|table|home|ফার্নিচার|আসবাব/i, "fa-couch"],
  [/electronic|gadget|charger|cable|ইলেকট্রনিক/i, "fa-plug"],
  [/toy|game|খেলনা/i, "fa-puzzle-piece"],
  [/jewel|ring|necklace|gold|গয়না/i, "fa-gem"],
  [/gift|উপহার/i, "fa-gift"],
  [/baby|kid|child|শিশু/i, "fa-baby"],
];

export function iconFor(...names) {
  const text = names.filter(Boolean).join(" ");
  const hit = ICONS.find(([pattern]) => pattern.test(text));
  return "fa-solid " + (hit ? hit[1] : "fa-bag-shopping");
}

/** Same name, same palette: a stable number from 0 to `size - 1`. */
export function pick(text, size = 6) {
  let hash = 0;
  for (const ch of String(text || "")) hash = (hash * 31 + ch.codePointAt(0)) >>> 0;
  return hash % size;
}

/** `/shop`, `shop`, `https://…`, `#`, `tel:…` → what an <a> needs and whether it leaves the app. */
export function resolveLink(href, fallback = "/shop") {
  const raw = String(href || "").trim();
  if (!raw || raw === "#") return { href: fallback, external: false };
  if (/^(https?:)?\/\//i.test(raw) || /^(tel|mailto|sms|whatsapp):/i.test(raw)) return { href: raw, external: true };
  return { href: raw.startsWith("/") ? raw : "/" + raw, external: false };
}
