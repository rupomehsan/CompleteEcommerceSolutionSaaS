import { reactive } from "vue";
import axios from "axios";

// Shared, module-level reactive cache so all 16 section cards read/write
// the same `content_management_settings` rows without each doing its own
// fetch. One row per section (matched by `title` = the section key).
const state = reactive({
  loaded: false,
  loading: false,
  items: {}, // key -> { id, slug, is_active: boolean }
});

function extractList(payload) {
  if (Array.isArray(payload)) return payload;
  if (payload && Array.isArray(payload.data)) return payload.data;
  if (payload && payload.data && Array.isArray(payload.data.data)) return payload.data.data;
  return [];
}

async function ensureLoaded() {
  if (state.loaded || state.loading) return;
  state.loading = true;
  try {
    const res = await axios.get("content-management-settings", {
      params: { get_all: 1, limit: 50 },
    });
    const list = extractList(res.data);
    list.forEach((row) => {
      if (!row?.title) return;
      state.items[row.title] = {
        id: row.id,
        slug: row.slug,
        is_active: row.is_active === "yes",
      };
    });
    state.loaded = true;
  } catch (e) {
    console.error("Failed to load content management settings:", e);
  } finally {
    state.loading = false;
  }
}

function isActive(key) {
  const item = state.items[key];
  return item ? item.is_active : true;
}

async function setActive(key, active) {
  const previous = state.items[key];
  state.items[key] = { ...(previous || {}), is_active: active };

  try {
    const payload = { title: key, is_active: active ? "yes" : "no" };
    const res = previous && previous.slug
      ? await axios.post(`content-management-settings/update/${previous.slug}`, payload)
      : await axios.post("content-management-settings/store", payload);

    const saved = res.data?.data;
    if (saved) {
      state.items[key] = {
        id: saved.id,
        slug: saved.slug,
        is_active: saved.is_active === "yes",
      };
    }
  } catch (e) {
    console.error("Failed to save content setting for", key, e);
    state.items[key] = previous || { is_active: !active };
  }
}

export default { state, ensureLoaded, isActive, setActive };
