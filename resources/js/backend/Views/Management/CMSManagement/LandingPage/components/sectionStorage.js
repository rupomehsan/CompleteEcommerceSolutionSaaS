const STORAGE_KEY = "cms_body_content";

function readAll() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    return raw ? JSON.parse(raw) : {};
  } catch (e) {
    console.error("Failed to read body content from storage:", e);
    return {};
  }
}

function writeAll(all) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(all));
}

export function loadSection(key, defaults) {
  const all = readAll();
  return { ...defaults, ...(all[key] || {}) };
}

export function saveSection(key, data) {
  const all = readAll();
  all[key] = data;
  writeAll(all);
}

export function notifySaved() {
  if (typeof window !== "undefined" && typeof window.s_alert === "function") {
    window.s_alert("Data successfully saved");
  } else {
    alert("সংরক্ষণ হয়েছে");
  }
}
