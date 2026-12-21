<template>
  <tr
    v-for="(item, dataindex) in data"
    :key="item.id"
    :class="[`table_rows table_row_${item.id}`, { 'is-selected': isSelected(item) }]"
  >
    <td class="col-check"><select-single :data="item" /></td>

    <template v-for="(key, index) in moduleSetup.table_row_data" :key="index">

      <!-- Serial # (continues across pages) -->
      <td v-if="key === 'id'" class="col-index">{{ offset + dataindex + 1 }}</td>

      <!-- Status (status, order_status, payment_status …) -->
      <td v-else-if="key === 'status' || key.endsWith('_status')">
        <span v-if="item[key]" class="status-badge" :class="statusTone(item[key])">{{ item[key] }}</span>
        <span v-else class="tb-none">—</span>
      </td>

      <!-- Single image (thumbnail_image, user_image, photo …) -->
      <td v-else-if="isSingleImg(key, item[key])">
        <img
          :src="toUrl(item[key])"
          class="tb-img"
          alt="image"
          loading="lazy"
          @click="openLb([toUrl(item[key])], 0)"
        />
      </td>

      <!-- Image array (images, gallery …) — first thumb + count badge -->
      <td v-else-if="isImgArray(key, item[key])">
        <div v-if="asArray(item[key]).length" class="tb-img-group">
          <img
            :src="toUrl(asArray(item[key])[0])"
            class="tb-img"
            alt="image"
            loading="lazy"
            @click="openLb(asArray(item[key]).map(toUrl), 0)"
          />
          <span v-if="asArray(item[key]).length > 1" class="tb-img-count">
            +{{ asArray(item[key]).length - 1 }}
          </span>
        </div>
        <span v-else class="tb-none">—</span>
      </td>

      <!-- URL -->
      <td v-else-if="isUrl(item[key])" class="max-w-120">
        <a :href="item[key]" target="_blank" rel="noopener noreferrer" class="tb-link" :title="item[key]">
          {{ truncate(item[key], 30) }}
        </a>
      </td>

      <!-- Dates -->
      <td v-else-if="isDateKey(key)" class="cell-muted" :title="fullDate(item[key])">
        {{ shortDate(item[key]) }}
      </td>

      <!-- Default: smart-truncated cell value -->
      <td
        v-else
        class="max-w-120"
        :class="{ 'cell-strong': PRIMARY_KEY.test(key) }"
        :title="titleFor(item[key])"
      >
        {{ cellValue(item[key], key) }}
      </td>

    </template>

    <td class="col-actions"><table-row-action :item="item" /></td>
  </tr>

  <!-- ══ Lightbox ════════════════════════════════════════════════════ -->
  <Teleport to="body">
    <Transition name="lb-fade">
      <div v-if="lb.open" class="tb-lb-backdrop" @click.self="closeLb">
        <button class="tb-lb-close" aria-label="Close preview" @click="closeLb">&#x2715;</button>

        <button v-if="lb.images.length > 1" class="tb-lb-arrow tb-lb-prev" aria-label="Previous image" @click.stop="lbStep(-1)">&#x2039;</button>

        <img :src="lb.images[lb.idx]" class="tb-lb-img" alt="preview" @click.stop />

        <button v-if="lb.images.length > 1" class="tb-lb-arrow tb-lb-next" aria-label="Next image" @click.stop="lbStep(1)">&#x203a;</button>

        <div class="tb-lb-caption" v-if="lb.images.length > 1">
          {{ lb.idx + 1 }} / {{ lb.images.length }}
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, inject, reactive } from 'vue';
import TableRowAction from './TableRowAction.vue';
import SelectSingle   from './select_data/SelectSingle.vue';

const moduleSetup = inject('moduleSetup');
const dataStoreConstructor = inject('dataStoreConstructor', null);
defineProps(['data']);

const store = computed(() => (dataStoreConstructor ? dataStoreConstructor() : null));
const offset = computed(() => {
  const from = Number(store.value?.all?.from);
  return Number.isFinite(from) && from > 0 ? from - 1 : 0;
});
const isSelected = (item) => Boolean(store.value?.selected?.some?.((s) => s.id === item.id));

// ── Lightbox ──────────────────────────────────────────────────────────
const lb = reactive({ open: false, images: [], idx: 0 });

const lbKey = (e) => {
  if (e.key === 'Escape')     closeLb();
  if (e.key === 'ArrowRight') lbStep(1);
  if (e.key === 'ArrowLeft')  lbStep(-1);
};
const openLb = (images, idx = 0) => {
  lb.images = images.filter(Boolean);
  lb.idx    = idx;
  lb.open   = true;
  document.body.style.overflow = 'hidden';
  document.addEventListener('keydown', lbKey);
};
const closeLb = () => {
  lb.open = false;
  document.body.style.overflow = '';
  document.removeEventListener('keydown', lbKey);
};
const lbStep = (dir) => { lb.idx = (lb.idx + dir + lb.images.length) % lb.images.length; };

// ── Helpers ───────────────────────────────────────────────────────────
const IMG_EXT = /\.(jpe?g|jpg|png|gif|webp|bmp|svg|ico|avif)(\?.*)?$/i;
const PRIMARY_KEY = /^(name|title|full_name|label|subject|user_name)$/i;
// Timestamps and *_at / *_date columns are shown as dates.
const DATE_KEY_RE = /(^|_)(at|date)$/;
const isDateKey = (key) => DATE_KEY_RE.test(String(key));

const toUrl = (path) => {
  if (!path) return '';
  const s = String(path).trim();
  if (s.startsWith('http') || s.startsWith('data:') || s.startsWith('/')) return s;
  return '/' + s;
};

const asArray = (v) => {
  if (Array.isArray(v)) return v.map(String).filter(Boolean);
  if (typeof v === 'string') {
    const t = v.trim();
    if (t.startsWith('[')) { try { return JSON.parse(t).map(String).filter(Boolean); } catch { /**/ } }
    return t.split(',').map(s => s.trim()).filter(Boolean);
  }
  return [];
};

const looksLikeImg  = (v) => typeof v === 'string' && IMG_EXT.test(v.trim());
const SINGLE_IMG_RE = /thumbnail|_image$|^image$|photo$|avatar/i;
const MULTI_IMG_RE  = /^images$|^gallery$|^photos$|_images$/i;

// Absolute URLs / root paths may be images without an extension (CDNs).
const looksLikeImgOrUrl = (v) => looksLikeImg(v) || /^(https?:\/\/|\/|data:image\/)/i.test(String(v).trim());

const isSingleImg = (key, val) => SINGLE_IMG_RE.test(key) && looksLikeImg(val);
const isImgArray  = (key, val) => {
  if (!val) return false;
  const items = asArray(val);
  if (!items.length) return false;
  if (MULTI_IMG_RE.test(key)) return items.some(looksLikeImgOrUrl);
  if (Array.isArray(val)) return items.every(looksLikeImg);
  return false;
};
const isUrl = (val) => typeof val === 'string' && /^https?:\/\//i.test(val.trim());

const truncate = (s, len = 30) => {
  const str = String(s ?? '');
  return str.length > len ? str.slice(0, len) + '…' : str;
};

const stripHtml = (html) => html.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();

const STATUS_TONES = {
  active: 'is-success',
  published: 'is-success',
  approved: 'is-success',
  completed: 'is-success',
  delivered: 'is-success',
  inactive: 'is-warning',
  pending: 'is-warning',
  confirmed: 'is-info',
  processing: 'is-info',
  shipped: 'is-info',
  scheduled: 'is-info',
  draft: '',
  rejected: 'is-danger',
  failed: 'is-danger',
  cancelled: 'is-danger',
  returned: 'is-danger',
  blocked: 'is-danger',
  trashed: 'is-danger',
  deleted: 'is-danger',
};
const statusTone = (value) => STATUS_TONES[String(value).toLowerCase()] ?? '';

const shortFormat = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium' });
const longFormat = new Intl.DateTimeFormat(undefined, { dateStyle: 'full', timeStyle: 'short' });
const toDate = (val) => {
  if (!val) return null;
  const d = new Date(val);
  return Number.isNaN(d.getTime()) ? null : d;
};
const shortDate = (val) => {
  const d = toDate(val);
  return d ? shortFormat.format(d) : (val || '—');
};
const fullDate = (val) => {
  const d = toDate(val);
  return d ? longFormat.format(d) : '';
};

const cellValue = (val, key) => {
  if (val === null || val === undefined || val === '') return '—';
  if (typeof val === 'boolean') return val ? 'Yes' : 'No';

  if (typeof val === 'string') {
    const clean = val.includes('<') ? stripHtml(val) : val;
    return truncate(clean, 30);
  }
  if (Array.isArray(val)) {
    if (!val.length) return '—';
    const preview = val.slice(0, 2).join(', ');
    return val.length > 2 ? `${preview} (+${val.length - 2})` : preview;
  }
  if (typeof val === 'object') {
    for (const k of ['title', 'name', 'label']) { if (val[k]) return truncate(val[k], 30); }
    return '…';
  }
  return String(val);
};

// Full value on hover when the cell was truncated
const titleFor = (val) => {
  if (typeof val !== 'string') return undefined;
  const clean = val.includes('<') ? stripHtml(val) : val;
  return clean.length > 30 ? clean : undefined;
};
</script>

<style scoped>
/* ── Table image thumbnail ───────────────────────────────────────────── */
.tb-img {
  width: 44px; height: 32px;
  object-fit: cover; border-radius: 6px;
  border: 1px solid var(--border-color);
  background: var(--surface-2);
  cursor: zoom-in; transition: opacity .15s, transform .15s;
  display: block;
}
.tb-img:hover { opacity: .85; transform: scale(1.05); }

/* image array: first thumb + count badge */
.tb-img-group { position: relative; display: inline-flex; vertical-align: middle; }
.tb-img-count {
  position: absolute; bottom: 3px; right: 3px;
  background: rgba(0,0,0,.6); color: #fff;
  font-size: .65rem; font-weight: 600;
  padding: 1px 5px; border-radius: 10px;
  pointer-events: none; line-height: 1.4;
}

/* ── URL link ────────────────────────────────────────────────────────── */
.tb-link {
  color: var(--primary-fg);
  font-size: .8125rem; word-break: break-all;
}
.tb-link:hover { text-decoration: underline; }

/* ── Empty placeholder ───────────────────────────────────────────────── */
.tb-none { color: var(--text-4); font-size: .8rem; }

/* ══ Lightbox ════════════════════════════════════════════════════════ */
.tb-lb-backdrop {
  position: fixed; inset: 0; z-index: 99999;
  background: rgba(0,0,0,.88);
  display: flex; align-items: center; justify-content: center;
}
.tb-lb-img {
  max-width: 90vw; max-height: 88vh;
  object-fit: contain; border-radius: 6px;
  box-shadow: 0 8px 40px rgba(0,0,0,.6);
  user-select: none;
}
.tb-lb-close {
  position: absolute; top: 16px; right: 20px;
  background: rgba(255,255,255,.15); border: none;
  color: #fff; font-size: 1.3rem; width: 36px; height: 36px;
  border-radius: 50%; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: background .15s;
}
.tb-lb-close:hover { background: rgba(255,255,255,.3); }

.tb-lb-arrow {
  position: absolute; top: 50%; transform: translateY(-50%);
  background: rgba(255,255,255,.12); border: none;
  color: #fff; font-size: 2.2rem; width: 46px; height: 68px;
  border-radius: 6px; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: background .15s; user-select: none;
}
.tb-lb-arrow:hover { background: rgba(255,255,255,.25); }
.tb-lb-prev { left: 16px; }
.tb-lb-next { right: 16px; }

.tb-lb-caption {
  position: absolute; bottom: 16px;
  color: rgba(255,255,255,.7); font-size: .82rem;
  background: rgba(0,0,0,.4); padding: 3px 14px; border-radius: 20px;
}

/* Fade transition */
.lb-fade-enter-active, .lb-fade-leave-active { transition: opacity .2s ease; }
.lb-fade-enter-from,  .lb-fade-leave-to      { opacity: 0; }
</style>
