<template>
  <div class="profile-page">
    <page-header title="My profile" subtitle="Your personal details, contact info and account security." icon="fa-regular fa-circle-user" />

    <div v-if="!ready" class="card"><div class="card-body text-muted">Loading…</div></div>

    <div v-else class="row g-3">
      <!-- Summary -->
      <div class="col-xl-4 col-lg-5">
        <div class="card profile-card">
          <div class="profile-cover" aria-hidden="true"></div>
          <div class="card-body text-center">
            <div class="avatar-wrap">
              <img v-if="preview" :src="preview" class="avatar-img" alt="" />
              <user-avatar v-else :src="user.image" :name="form.name" :size="104" class="profile-avatar" />
              <button type="button" class="avatar-edit" title="Change photo" aria-label="Change photo" @click="$refs.file.click()">
                <i class="fa-solid fa-camera" aria-hidden="true"></i>
              </button>
              <input ref="file" type="file" accept="image/png,image/jpeg,image/webp" class="d-none" @change="pickImage" />
            </div>
            <h5 class="profile-name">{{ form.name || "Your name" }}</h5>
            <p class="profile-mail">{{ form.email }}</p>
            <span v-if="user.role?.name" class="badge badge-primary">
              <i class="fa-solid fa-user-shield" aria-hidden="true"></i> {{ user.role.name }}
            </span>
            <p v-if="imageFile" class="small text-muted mt-2 mb-0">New photo selected. Save to apply.</p>
          </div>

          <div class="card-footer">
            <div class="completeness">
              <div class="d-flex justify-content-between small mb-1">
                <span>Profile complete</span><b>{{ completeness }}%</b>
              </div>
              <div class="meter"><span :style="{ width: completeness + '%' }"></span></div>
              <p v-if="missing.length" class="small text-muted mt-2 mb-0">Add {{ missing.join(", ") }} to complete it.</p>
            </div>

            <div class="kv-list mt-3">
              <div class="kv-row"><span class="kv-key"><i class="fa-solid fa-phone"></i> Phone</span><span class="kv-value">{{ phones[0] || "—" }}</span></div>
              <div class="kv-row"><span class="kv-key"><i class="fa-solid fa-location-dot"></i> Location</span><span class="kv-value">{{ location || "—" }}</span></div>
              <div v-if="memberSince" class="kv-row"><span class="kv-key"><i class="fa-regular fa-calendar"></i> Member since</span><span class="kv-value">{{ memberSince }}</span></div>
            </div>

            <div v-if="socials.some((s) => s.media_link)" class="profile-social">
              <a v-for="(s, i) in socials.filter((s) => s.media_link)" :key="i" :href="s.media_link" target="_blank" rel="noopener noreferrer"
                 class="btn btn-light btn-sm btn-icon" :title="s.media_name" :aria-label="s.media_name">
                <i :class="socialIcon(s.media_name)" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Forms -->
      <div class="col-xl-8 col-lg-7">
        <div class="card">
          <div class="card-header profile-tabs-header">
            <ul class="nav nav-tabs" role="tablist">
              <li class="nav-item">
                <button type="button" role="tab" class="nav-link" :class="{ active: tab === 'profile' }" :aria-selected="tab === 'profile'" @click="tab = 'profile'">
                  <i class="fa-regular fa-id-card" aria-hidden="true"></i> Profile details
                </button>
              </li>
              <li class="nav-item">
                <button type="button" role="tab" class="nav-link" :class="{ active: tab === 'security' }" :aria-selected="tab === 'security'" @click="tab = 'security'">
                  <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Security
                </button>
              </li>
            </ul>
          </div>

          <!-- Profile -->
          <form v-if="tab === 'profile'" class="card-body" novalidate @submit.prevent="saveProfile">
            <section class="form-section">
              <h6 class="section-title">Basic information</h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="p-name">Full name <span class="req">*</span></label>
                  <input id="p-name" v-model.trim="form.name" maxlength="30" class="form-control" :class="{ 'is-invalid': errors.name }" autocomplete="name" />
                  <div class="invalid-feedback">{{ errors.name }}</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="p-email">Email <span class="req">*</span></label>
                  <input id="p-email" v-model.trim="form.email" type="email" maxlength="50" class="form-control" :class="{ 'is-invalid': errors.email }" autocomplete="email" />
                  <div class="invalid-feedback">{{ errors.email }}</div>
                  <small class="text-muted">You sign in with this email. Order and account emails come here too.</small>
                </div>
              </div>
            </section>

            <section class="form-section">
              <h6 class="section-title">Contact</h6>
              <label class="form-label">Phone numbers</label>
              <div v-for="(p, i) in phones" :key="'p' + i" class="d-flex gap-2 mb-2">
                <input v-model.trim="phones[i]" type="tel" class="form-control" placeholder="01XXXXXXXXX" autocomplete="tel" />
                <button type="button" class="btn btn-icon btn-soft-danger flex-shrink-0" aria-label="Remove phone" @click="phones.splice(i, 1)">
                  <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
              </div>
              <button type="button" class="btn btn-sm btn-soft-primary" @click="phones.push('')">
                <i class="fa-solid fa-plus" aria-hidden="true"></i> Add phone
              </button>

              <label class="form-label mt-3">Social links</label>
              <div v-for="(s, i) in socials" :key="'s' + i" class="d-flex gap-2 mb-2">
                <select v-model="s.media_name" class="form-select social-select" aria-label="Platform">
                  <option v-for="name in platforms" :key="name" :value="name">{{ name[0].toUpperCase() + name.slice(1) }}</option>
                </select>
                <input v-model.trim="s.media_link" type="url" class="form-control" placeholder="https://facebook.com/yourpage" />
                <button type="button" class="btn btn-icon btn-soft-danger flex-shrink-0" aria-label="Remove link" @click="socials.splice(i, 1)">
                  <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
              </div>
              <button type="button" class="btn btn-sm btn-soft-primary" @click="socials.push({ media_name: 'facebook', media_link: '' })">
                <i class="fa-solid fa-plus" aria-hidden="true"></i> Add link
              </button>
            </section>

            <section class="form-section">
              <h6 class="section-title">Address</h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="p-city">City</label>
                  <input id="p-city" v-model.trim="form.city" class="form-control" placeholder="Dhaka" autocomplete="address-level2" />
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="p-state">Division / State</label>
                  <input id="p-state" v-model.trim="form.state" class="form-control" placeholder="Dhaka Division" autocomplete="address-level1" />
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="p-post">Post code</label>
                  <input id="p-post" v-model.trim="form.post" class="form-control" placeholder="1207" autocomplete="postal-code" />
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="p-country">Country</label>
                  <input id="p-country" v-model.trim="form.country" class="form-control" placeholder="Bangladesh" autocomplete="country-name" />
                </div>
              </div>
            </section>

            <div class="save-bar">
              <span class="small text-muted">{{ dirty ? "You have unsaved changes." : "All changes saved." }}</span>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-light" :disabled="!dirty || saving" @click="reset">Discard</button>
                <button type="submit" class="btn btn-primary" :disabled="saving">
                  <span v-if="saving" class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Save changes
                </button>
              </div>
            </div>
          </form>

          <!-- Security -->
          <form v-else class="card-body" novalidate @submit.prevent="savePassword">
            <section class="form-section">
              <h6 class="section-title">Change password</h6>
              <p class="small text-muted">Use at least 8 characters. A mix of letters, numbers and symbols is strongest.</p>
              <div class="row g-3" style="max-width: 520px">
                <div class="col-12">
                  <label class="form-label" for="s-cur">Current password</label>
                  <div class="input-group has-validation">
                    <input id="s-cur" v-model="pw.current_password" :type="show.cur ? 'text' : 'password'" class="form-control" :class="{ 'is-invalid': pwErrors.current_password }" autocomplete="current-password" />
                    <button type="button" class="btn btn-light" :aria-label="show.cur ? 'Hide password' : 'Show password'" @click="show.cur = !show.cur"><i :class="show.cur ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i></button>
                    <div class="invalid-feedback">{{ pwErrors.current_password }}</div>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label" for="s-new">New password</label>
                  <div class="input-group has-validation">
                    <input id="s-new" v-model="pw.new_password" :type="show.new ? 'text' : 'password'" class="form-control" :class="{ 'is-invalid': pwErrors.new_password }" autocomplete="new-password" />
                    <button type="button" class="btn btn-light" :aria-label="show.new ? 'Hide password' : 'Show password'" @click="show.new = !show.new"><i :class="show.new ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i></button>
                    <div class="invalid-feedback">{{ pwErrors.new_password }}</div>
                  </div>
                  <div v-if="pw.new_password" class="strength mt-2">
                    <div class="meter"><span :class="strength.cls" :style="{ width: strength.pct + '%' }"></span></div>
                    <small :class="strength.text">{{ strength.label }}</small>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label" for="s-conf">Confirm new password</label>
                  <input id="s-conf" v-model="pw.confirm_new_password" :type="show.new ? 'text' : 'password'" class="form-control" :class="{ 'is-invalid': pwErrors.confirm_new_password || mismatch }" autocomplete="new-password" />
                  <div class="invalid-feedback">{{ pwErrors.confirm_new_password || "Passwords do not match" }}</div>
                </div>
              </div>
            </section>
            <div class="save-bar">
              <span class="small text-muted"><i class="fa-solid fa-lock"></i> Your password is stored encrypted.</span>
              <button type="submit" class="btn btn-primary" :disabled="saving || !canSavePassword">
                <span v-if="saving" class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Update password
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { auth_store } from "../../../../GlobalStore/auth_store";
import { mapState, mapActions } from "pinia";

const PLATFORMS = ["facebook", "instagram", "youtube", "tiktok", "whatsapp", "telegram", "linkedin", "twitter", "pinterest", "other"];
const ICONS = {
  facebook: "fa-brands fa-facebook-f", instagram: "fa-brands fa-instagram", youtube: "fa-brands fa-youtube", tiktok: "fa-brands fa-tiktok",
  whatsapp: "fa-brands fa-whatsapp", telegram: "fa-brands fa-telegram", linkedin: "fa-brands fa-linkedin-in", twitter: "fa-brands fa-x-twitter",
  pinterest: "fa-brands fa-pinterest-p",
};

const parseList = (value) => {
  if (Array.isArray(value)) return value;
  if (!value) return [];
  try {
    const list = JSON.parse(value);
    return Array.isArray(list) ? list : [String(list)];
  } catch {
    return [String(value)];
  }
};

export default {
  data: () => ({
    tab: "profile",
    form: {},
    phones: [],
    socials: [],
    original: "",
    imageFile: null,
    preview: null,
    errors: {},
    pw: { current_password: "", new_password: "", confirm_new_password: "" },
    pwErrors: {},
    show: { cur: false, new: false },
    saving: false,
    platforms: PLATFORMS,
  }),

  computed: {
    ...mapState(auth_store, { user: "auth_info" }),
    ready() {
      return Boolean(this.user && this.user.id);
    },
    snapshot() {
      return JSON.stringify([this.form, this.phones, this.socials, Boolean(this.imageFile)]);
    },
    dirty() {
      return this.original !== "" && this.snapshot !== this.original;
    },
    location() {
      return [this.form.city, this.form.country].filter(Boolean).join(", ");
    },
    memberSince() {
      const at = this.user?.created_at;
      return at ? new Date(at).toLocaleDateString("en-GB", { month: "long", year: "numeric" }) : "";
    },
    checks() {
      return [
        ["photo", Boolean(this.preview || (this.user?.image && !/avatar\.png$/.test(this.user.image)))],
        ["name", Boolean(this.form.name)],
        ["email", Boolean(this.form.email)],
        ["phone", this.phones.some(Boolean)],
        ["address", Boolean(this.form.city && this.form.country)],
        ["a social link", this.socials.some((s) => s.media_link)],
      ];
    },
    completeness() {
      return Math.round((this.checks.filter(([, ok]) => ok).length / this.checks.length) * 100);
    },
    missing() {
      return this.checks.filter(([, ok]) => !ok).map(([name]) => name);
    },
    strength() {
      const p = this.pw.new_password || "";
      let score = 0;
      if (p.length >= 8) score++;
      if (p.length >= 12) score++;
      if (/[a-z]/.test(p) && /[A-Z]/.test(p)) score++;
      if (/\d/.test(p)) score++;
      if (/[^A-Za-z0-9]/.test(p)) score++;
      if (p.length < 8) return { pct: 20, cls: "bad", text: "text-danger", label: "Too short (at least 8 characters)" };
      if (score <= 2) return { pct: 45, cls: "weak", text: "text-warning", label: "Weak" };
      if (score <= 3) return { pct: 70, cls: "ok", text: "text-info", label: "Good" };
      return { pct: 100, cls: "strong", text: "text-success", label: "Strong" };
    },
    mismatch() {
      return Boolean(this.pw.confirm_new_password) && this.pw.confirm_new_password !== this.pw.new_password;
    },
    canSavePassword() {
      return this.pw.current_password && this.pw.new_password.length >= 8 && !this.mismatch && this.pw.confirm_new_password;
    },
  },

  watch: {
    user: { handler() { this.reset(); }, immediate: true },
  },

  created() {
    if (!this.ready) this.check_is_auth();
  },

  beforeUnmount() {
    if (this.preview) URL.revokeObjectURL(this.preview);
  },

  methods: {
    ...mapActions(auth_store, ["check_is_auth"]),

    reset() {
      if (!this.ready) return;
      const u = this.user;
      const a = u.address || {};
      this.form = {
        name: u.name || "", email: u.email || "",
        city: a.city || "", state: a.state || "", post: a.post || "", country: a.country || "",
      };
      this.phones = parseList(a.phone_number).filter(Boolean);
      const links = Array.isArray(u.social_links) && u.social_links.length ? u.social_links : parseList(a.social_media);
      this.socials = links
        .filter((s) => s && typeof s === "object")
        .map((s) => ({ media_name: PLATFORMS.includes(s.media_name) ? s.media_name : "other", media_link: s.link || s.media_link || "" }));
      this.clearImage();
      this.errors = {};
      this.$nextTick(() => (this.original = this.snapshot));
    },

    pickImage(e) {
      const file = e.target.files?.[0];
      e.target.value = "";
      if (!file) return;
      if (!/^image\/(png|jpe?g|webp)$/.test(file.type)) return window.s_alert?.("Choose a JPG, PNG or WEBP image", "error");
      if (file.size > 2 * 1024 * 1024) return window.s_alert?.("The image must be 2 MB or smaller", "error");
      this.clearImage();
      this.imageFile = file;
      this.preview = URL.createObjectURL(file);
    },

    clearImage() {
      if (this.preview) URL.revokeObjectURL(this.preview);
      this.preview = null;
      this.imageFile = null;
    },

    firstErrors(errors) {
      return Object.fromEntries(Object.entries(errors || {}).map(([k, v]) => [k, Array.isArray(v) ? v[0] : v]));
    },

    validateProfile() {
      const e = {};
      if (!this.form.name) e.name = "Enter your name";
      if (!/^\S+@\S+\.\S+$/.test(this.form.email || "")) e.email = "Enter a valid email";
      this.errors = e;
      return !Object.keys(e).length;
    },

    async saveProfile() {
      if (!this.validateProfile()) return;
      const data = new FormData();
      Object.entries(this.form).forEach(([k, v]) => data.append(k, v ?? ""));
      data.append("phone_numbers", JSON.stringify(this.phones.filter(Boolean)));
      data.append("social_media", JSON.stringify(this.socials.filter((s) => s.media_link)));
      if (this.imageFile) data.append("image", this.imageFile);

      this.saving = true;
      try {
        const res = await axios.post("user-profile-update", data);
        window.s_alert?.(res.data.message || "Profile updated");
        await this.check_is_auth();
      } catch (err) {
        const body = err.response?.data;
        if (body?.errors) this.errors = this.firstErrors(body.errors);
        window.s_alert?.(body?.errors ? "Please fix the marked fields" : body?.message || "Could not save. Try again.", "error");
      } finally {
        this.saving = false;
      }
    },

    async savePassword() {
      if (!this.canSavePassword) return;
      this.saving = true;
      this.pwErrors = {};
      try {
        const res = await axios.post("user-change-password", this.pw);
        window.s_alert?.(res.data.message || "Password changed");
        this.pw = { current_password: "", new_password: "", confirm_new_password: "" };
      } catch (err) {
        const body = err.response?.data;
        if (body?.errors) this.pwErrors = this.firstErrors(body.errors);
        window.s_alert?.(body?.errors ? Object.values(this.pwErrors)[0] : body?.message || "Could not change the password", "error");
      } finally {
        this.saving = false;
      }
    },

    socialIcon(name) {
      return ICONS[name] || "fa-solid fa-globe";
    },
  },
};
</script>

<style scoped>
.profile-card { overflow: hidden; }
.profile-cover {
  height: 110px;
  background:
    radial-gradient(120% 140% at 0% 0%, rgb(var(--primary-rgb) / 0.55), transparent 60%),
    radial-gradient(120% 140% at 100% 0%, rgb(var(--violet-rgb) / 0.45), transparent 60%),
    var(--surface-3);
}
.profile-card .card-body { padding-top: 0; }
.avatar-wrap { position: relative; width: 104px; height: 104px; margin: -52px auto 12px; }
.avatar-img, .profile-avatar { width: 104px; height: 104px; border-radius: 50%; object-fit: cover; box-shadow: 0 0 0 4px var(--surface); }
.avatar-edit {
  position: absolute; right: 2px; bottom: 2px; width: 32px; height: 32px; border-radius: 50%;
  border: 2px solid var(--surface); background: var(--primary, #2453d6); color: #fff; font-size: 13px;
  display: grid; place-items: center; cursor: pointer;
}
.avatar-edit:hover { filter: brightness(1.1); }
.profile-name { margin: 0 0 2px; font-size: 1.1rem; }
.profile-mail { margin: 0 0 12px; font-size: 13px; color: var(--text-3); word-break: break-all; }
.profile-social { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
.kv-key i { width: 16px; color: var(--text-3); }

.meter { height: 6px; border-radius: 6px; background: var(--surface-3, #e9ecef); overflow: hidden; }
.meter span { display: block; height: 100%; border-radius: 6px; background: var(--primary, #2453d6); transition: width 0.25s ease; }
.meter span.bad { background: #dc3545; }
.meter span.weak { background: #f0a020; }
.meter span.ok { background: #0ea5e9; }
.meter span.strong { background: #16a34a; }

.profile-tabs-header { min-height: 0; padding: 0 12px; overflow: hidden; }
.profile-tabs-header .nav-tabs { flex-wrap: nowrap; overflow: visible; }
.form-label { display: block; margin-bottom: 6px; font-weight: 600; }
.profile-tabs-header .nav-tabs { width: 100%; margin-bottom: -1px; border-bottom: 0; }
.profile-tabs-header .nav-link { padding-top: 16px; padding-bottom: 14px; }

.form-section { padding-bottom: 20px; margin-bottom: 20px; border-bottom: 1px solid var(--border, rgba(0, 0, 0, 0.08)); }
.form-section:last-of-type { border-bottom: 0; margin-bottom: 0; }
.section-title { margin: 0 0 14px; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; color: var(--text-3); }
.req { color: #dc3545; }
.social-select { max-width: 150px; }
.save-bar {
  position: sticky; bottom: 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;
  margin: 8px -1.25rem -1.25rem; padding: 12px 1.25rem; background: var(--surface); border-top: 1px solid var(--border, rgba(0, 0, 0, 0.08));
}
</style>
