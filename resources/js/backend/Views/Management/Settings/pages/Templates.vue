<template>
  <div class="tpl-page">
    <page-header
      title="Website Template"
      subtitle="Choose how your HOME PAGE looks. Five templates are ready; the active one is shown to your visitors. Other pages keep their normal design."
      icon="fa-solid fa-palette"
    />

    <div v-if="loading" class="text-muted py-5 text-center">Loading templates…</div>

    <div v-else class="row g-4">
      <div v-for="t in templates" :key="t.key" class="col-12 col-md-6 col-xl-4">
        <div class="card tpl-card h-100" :class="{ active: t.active }">
          <!-- a small drawing of the page: colours of the template, sections in the order the visitor sees them -->
          <div class="tpl-shot" :style="{ background: t.swatch[0] }">
            <div class="tpl-bar" :style="{ background: t.key === 't4' ? t.swatch[0] : t.swatch[1] }"></div>
            <template v-for="(b, i) in wire[t.key]" :key="i">
              <div v-if="b === 'hero'" class="tpl-hero" :style="{ background: t.key === 't1' ? t.swatch[2] : (t.key === 't2' ? '#5a3a28' : t.swatch[2]), borderRadius: t.key === 't2' ? '14px' : t.key === 't3' ? '0' : '6px' }"></div>
              <div v-else-if="b === 'cats'" class="tpl-row">
                <span v-for="n in 5" :key="n" :style="{ background: t.swatch[1], borderRadius: t.key === 't3' ? '0' : t.key === 't5' ? '99px' : '50%', width: t.key === 't5' ? '26px' : '16px', height: t.key === 't5' ? '10px' : '16px' }"></span>
              </div>
              <div v-else-if="b === 'products'" class="tpl-grid" :style="{ gridTemplateColumns: `repeat(${t.key === 't5' ? 5 : 4}, 1fr)` }">
                <span v-for="n in (t.key === 't5' ? 10 : 8)" :key="n" :style="{ background: t.swatch[1], borderRadius: t.key === 't3' ? '0' : t.key === 't2' ? '6px' : '3px', outline: t.key === 't4' ? '1.5px solid ' + t.swatch[2] : 'none' }"></span>
              </div>
              <div v-else-if="b === 'strip'" class="tpl-strip" :style="{ background: t.key === 't4' ? t.swatch[0] === '#0f1115' ? '#0f1115' : t.swatch[1] : t.swatch[1], border: t.key === 't3' ? '1px solid ' + t.swatch[2] : 'none' }"></div>
              <div v-else-if="b === 'banner'" class="tpl-banner" :style="{ background: t.swatch[3], opacity: 0.85 }"></div>
              <div v-else class="tpl-lines"><i :style="{ background: t.swatch[1] }"></i><i :style="{ background: t.swatch[1] }"></i></div>
            </template>
          </div>

          <div class="card-body d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <h5 class="mb-0">{{ t.name }}</h5>
              <span v-if="t.active" class="badge bg-success"><i class="fa-solid fa-check"></i> Active</span>
            </div>
            <div class="d-flex gap-1 mb-2">
              <span v-for="(c, i) in t.swatch" :key="i" class="tpl-dot" :style="{ background: c }" :title="c"></span>
            </div>
            <p class="text-muted small mb-1">{{ t.tagline }}</p>
            <p class="small mb-3"><b>Best for:</b> {{ t.best_for }}</p>

            <div class="mt-auto d-flex gap-2">
              <a :href="previewUrl(t.key)" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm flex-fill">
                <i class="fa-regular fa-eye"></i> Preview
              </a>
              <button type="button" class="btn btn-sm flex-fill" :class="t.active ? 'btn-success' : 'btn-primary'" :disabled="t.active || busy" @click="activate(t)">
                <i v-if="busy === t.key" class="fa-solid fa-spinner fa-spin"></i>
                {{ t.active ? "Active now" : "Activate" }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <p class="small text-muted mt-3">
      <i class="fa-solid fa-circle-info"></i>
      Activating a template only changes the look and the order of the sections on your home page. Your products, texts, images and brand colour stay the same.
      “Preview” opens your real home page with that template, without saving anything.
    </p>
  </div>
</template>

<script>
export default {
  name: "WebsiteTemplatesPage",
  data() {
    return {
      loading: true,
      busy: "",
      templates: [],
      // sections of the drawing, in the order a visitor sees them in each template
      wire: {
        t1: ["hero", "strip", "cats", "products", "banner"],
        t2: ["hero", "cats", "products", "banner", "strip"],
        t3: ["hero", "products", "cats", "banner", "lines"],
        t4: ["hero", "strip", "products", "banner", "cats"],
        t5: ["cats", "hero", "products", "banner", "strip"],
      },
    };
  },
  async mounted() {
    await this.load();
  },
  methods: {
    async load() {
      try {
        const { data } = await axios.get("website-templates");
        this.templates = data.data.templates;
      } catch {
        window.s_alert?.("Could not load the templates", "error");
      } finally {
        this.loading = false;
      }
    },
    previewUrl(key) {
      return `${location.origin}/?tpl=${key}`;
    },
    async activate(t) {
      this.busy = t.key;
      try {
        const { data } = await axios.post("website-templates/activate", { key: t.key });
        this.templates = data.data.templates;
        window.s_alert?.(`${t.name} template is now live on your home page`);
      } catch (e) {
        window.s_alert?.(e.response?.data?.message || "Could not activate the template", "error");
      } finally {
        this.busy = "";
      }
    },
  },
};
</script>

<style scoped>
.tpl-card { border: 2px solid transparent; transition: box-shadow 0.2s, border-color 0.2s; overflow: hidden; }
.tpl-card:hover { box-shadow: 0 10px 28px rgba(16, 24, 40, 0.12); }
.tpl-card.active { border-color: #198754; }
.tpl-shot { display: flex; flex-direction: column; gap: 6px; padding: 8px; height: 190px; border-bottom: 1px solid #e5e7eb; overflow: hidden; }
.tpl-bar { height: 12px; border-radius: 3px; flex: none; }
.tpl-hero { height: 58px; flex: none; }
.tpl-row { display: flex; justify-content: center; align-items: center; gap: 6px; height: 18px; flex: none; }
.tpl-grid { display: grid; gap: 4px; flex: none; }
.tpl-grid span { display: block; height: 22px; }
.tpl-strip { height: 12px; flex: none; border-radius: 3px; }
.tpl-banner { height: 16px; flex: none; border-radius: 4px; }
.tpl-lines { display: grid; gap: 4px; flex: none; }
.tpl-lines i { display: block; height: 5px; border-radius: 3px; }
.tpl-dot { width: 16px; height: 16px; border-radius: 50%; border: 1px solid rgba(0, 0, 0, 0.15); }
</style>
