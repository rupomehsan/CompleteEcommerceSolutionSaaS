/**
 * Turn identifiers into readable labels.
 *   humanize("BlogCategory")    -> "Blog Category"
 *   humanize("blog_category_id")-> "Blog Category ID"
 *   humanize("created_at")      -> "Created At"
 * Strings that already contain spaces are returned as written, so
 * hand-written labels ("Roles & Permissions") keep their casing.
 */
const ACRONYMS = new Set(["id", "url", "uuid", "api", "csv", "seo", "ip", "sku"]);

// Names the shop owner knows differently: Upazila and Thana are called "Station" in the admin
const ALIASES = { upazila: "Station", thana: "Station" };

export function humanize(value) {
  if (value === null || value === undefined) return "";
  const text = String(value).trim();
  if (!text) return "";
  if (/\s/.test(text)) return text;

  return text
    .replace(/[_-]+/g, " ")
    .replace(/([a-z0-9])([A-Z])/g, "$1 $2")
    .replace(/([A-Z]+)([A-Z][a-z])/g, "$1 $2")
    .split(" ")
    .filter(Boolean)
    .map((word) => ALIASES[word.toLowerCase()] ?? (ACRONYMS.has(word.toLowerCase()) ? word.toUpperCase() : word[0].toUpperCase() + word.slice(1)))
    .join(" ");
}

/** Humanize every word of a phrase: "Edit BlogCategory" -> "Edit Blog Category". */
export function humanizeWords(value) {
  return String(value ?? "")
    .trim()
    .split(/\s+/)
    .filter(Boolean)
    .map((word) => humanize(word))
    .join(" ");
}

/** Naive English plural for UI copy: "Blog Category" -> "Blog Categories". */
export function pluralize(value) {
  const text = String(value ?? "").trim();
  if (!text) return text;
  if (/[^aeiou]y$/i.test(text)) return text.slice(0, -1) + "ies";
  if (/(s|x|z|ch|sh)$/i.test(text)) return text + "es";
  return text + "s";
}

/** Lower-case plural noun for copy such as "No blog categories found". */
export function entityLabel(prefix) {
  return pluralize(humanize(prefix)).toLowerCase();
}

export default humanize;
