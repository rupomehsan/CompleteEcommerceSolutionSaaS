<template>
  <Shell :title="$t('চেকআউট')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('কার্ট'), href: '/cart' }, { label: $t('চেকআউট') }]" />

    <div class="bz-wrap bz-section">
      <Steps :current="done ? 3 : 2" />

      <div v-if="done" class="bz-done" role="status">
        <span class="tick"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
        <h1>{{ $t("অর্ডার হয়ে গেছে, ধন্যবাদ!") }}</h1>
        <span class="no">{{ $t("অর্ডার নম্বর:") }} {{ done.order_number }}</span>
        <p>{{ $t("মোট {amount}। অর্ডার নিশ্চিত করতে আমরা শীঘ্রই আপনাকে ফোন করব। পণ্য হাতে পেয়ে টাকা দিন।", { amount: taka(done.total_amount) }) }}</p>
        <p v-if="done.account" class="bz-ok">{{ $t("অর্ডারটি আপনার অ্যাকাউন্টে সেভ হয়েছে। অবস্থা দেখতে আমার অর্ডারে যান।") }}</p>
        <div class="acts">
          <Link v-if="done.account" :href="`/account/orders/${done.order_number}`" class="bz-btn dark">{{ $t("অর্ডার ট্র্যাক করুন") }}</Link>
          <Link v-else :href="`/track?order=${done.order_number}`" class="bz-btn dark">{{ $t("অর্ডার ট্র্যাক করুন") }}</Link>
          <Link href="/shop" class="bz-btn">{{ $t("আরও কেনাকাটা করুন") }}</Link>
          <Link href="/" class="bz-btn outline">{{ $t("হোমে ফিরুন") }}</Link>
        </div>
      </div>

      <div v-else-if="!lines.length" class="bz-empty">
        <span class="bz-empty-ico"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
        <h1>{{ $t("কার্টে এখনো কিছু নেই") }}</h1>
        <p>{{ $t("অর্ডার করতে আগে পছন্দের পণ্য কার্টে যোগ করুন।") }}</p>
        <Link href="/shop" class="bz-btn">{{ $t("পণ্য দেখুন") }}</Link>
      </div>

      <template v-else>
      <h1 class="bz-page-title">{{ $t("চেকআউট") }}</h1>
      <form class="bz-two" style="margin-top: 26px" @submit.prevent="submit">
        <div>
          <div v-if="me" class="bz-acc-banner"><i class="fa-solid fa-circle-user" aria-hidden="true"></i><span>{{ $t("{name} হিসেবে অর্ডার করছেন", { name: me.name }) }} · <Link href="/account/orders">{{ $t("আমার অর্ডার") }}</Link></span></div>
          <div v-else class="bz-acc-banner">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
            <span>{{ $t("অ্যাকাউন্ট আছে?") }} <Link href="/account/login?next=/checkout">{{ $t("লগইন করুন") }}</Link> {{ $t("— অথবা অ্যাকাউন্ট ছাড়াই অর্ডার করুন।") }}</span>
          </div>
          <section class="bz-form-sec">
            <h2><b>1</b> {{ $t("আপনার তথ্য") }}</h2>
            <div class="bz-fields">
              <label class="bz-field">{{ $t("নাম") }} <input v-model.trim="form.customer_name" class="bz-input" name="customer_name" required maxlength="255" autocomplete="name" :placeholder="$t('আপনার পুরো নাম')" /></label>
              <label class="bz-field">{{ $t("মোবাইল নম্বর") }} <input v-model.trim="form.customer_phone" class="bz-input" name="customer_phone" required type="tel" inputmode="tel" pattern="(\+?88)?01[3-9][0-9]{8}" :title="$t('১১ সংখ্যার মোবাইল নম্বর, যেমন 01712345678')" autocomplete="tel" placeholder="01XXXXXXXXX" /></label>
            </div>
            <template v-if="!me">
              <label class="bz-check"><input v-model="makeAccount" type="checkbox" /> {{ $t("এই তথ্য দিয়ে আমার জন্য একটি অ্যাকাউন্ট খুলুন (অর্ডার ট্র্যাক করা যাবে)") }}</label>
              <label v-if="makeAccount" class="bz-field">{{ $t("পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)") }} <input v-model="form.password" class="bz-input" type="password" minlength="6" required autocomplete="new-password" /></label>
            </template>
          </section>

          <section class="bz-form-sec">
            <h2><b>2</b> {{ $t("ডেলিভারি এলাকা") }}</h2>
            <template v-if="geo.length">
              <div class="bz-fields bz-geo">
                <label class="bz-field">{{ $t("বিভাগ") }}
                  <select v-model="place.division" class="bz-input" name="delivery_division" required autocomplete="address-level1">
                    <option value="" disabled>{{ $t("বিভাগ বেছে নিন") }}</option>
                    <option v-for="d in geo" :key="d.name" :value="d.name">{{ label(d) }}</option>
                  </select>
                </label>
                <label class="bz-field">{{ $t("জেলা") }}
                  <select v-model="place.district" class="bz-input" name="delivery_district" required :disabled="!districts.length" autocomplete="address-level2">
                    <option value="" disabled>{{ $t("জেলা বেছে নিন") }}</option>
                    <option v-for="d in districts" :key="d.name" :value="d.name">{{ label(d) }}</option>
                  </select>
                </label>
                <label v-if="stations.length" class="bz-field">{{ $t("স্টেশন / থানা") }}
                  <select v-model="place.station" class="bz-input" name="delivery_thana" required autocomplete="address-level3">
                    <option value="" disabled>{{ $t("স্টেশন বেছে নিন") }}</option>
                    <option v-for="d in stations" :key="d.name" :value="d.name">{{ label(d) }}</option>
                  </select>
                </label>
                <label class="bz-field full">{{ $t("ঠিকানা (বাসা, রোড ও এলাকা)") }} <textarea v-model.trim="form.delivery_address" class="bz-input" name="delivery_address" required rows="3" autocomplete="street-address" :placeholder="$t('বাড়ি/ফ্ল্যাট নম্বর, রোড, এলাকার নাম')"></textarea></label>
              </div>
              <p v-if="place.district && !area" class="bz-error" role="alert">{{ $t("এই এলাকায় আমরা এখন ডেলিভারি দিই না।") }}</p>
              <p v-else-if="area" class="bz-geo-charge" role="status">
                <span>{{ area.area_name }}<small v-if="days(area.delivery_days)">{{ days(area.delivery_days) }}</small></span>
                <b>{{ taka(area.delivery_charge) }}</b>
              </p>
            </template>
            <div v-else>
              <label class="bz-field full" style="margin-bottom: 16px">{{ $t("পুরো ঠিকানা") }} <textarea v-model.trim="form.delivery_address" class="bz-input" name="delivery_address" required rows="3" autocomplete="street-address" :placeholder="$t('বাড়ি/রোড নম্বর, এলাকা, থানা, জেলা')"></textarea></label>
            </div>
            <div v-if="!geo.length" class="bz-areas" role="radiogroup" :aria-label="$t('ডেলিভারি এলাকা')">
              <label v-for="(a, i) in areaList" :key="i" class="bz-area">
                <input v-model="picked" type="radio" name="area" :value="i" required />
                <span class="card">
                  <span>{{ a.area_name }}<small v-if="days(a.delivery_days)">{{ days(a.delivery_days) }}</small></span>
                  <b>{{ taka(a.delivery_charge) }}</b>
                </span>
              </label>
            </div>
          </section>

          <section class="bz-form-sec">
            <h2><b>3</b> {{ $t("পেমেন্ট ও নোট") }}</h2>
            <div class="bz-pay">
              <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
              <div><b>{{ $t("ক্যাশ অন ডেলিভারি") }}</b><small>{{ $t("পণ্য হাতে পেয়ে টাকা দিন") }}</small></div>
            </div>
            <label class="bz-field">{{ $t("বিশেষ নির্দেশনা (না দিলেও চলবে)") }} <textarea v-model.trim="form.special_notes" class="bz-input" rows="2" :placeholder="$t('যেমন: বিকেলে ডেলিভারি দিন')"></textarea></label>
          </section>
        </div>

        <aside class="bz-summary">
          <h2>{{ $t("আপনার অর্ডার") }}</h2>
          <div class="bz-sumitems">
            <div v-for="line in lines" :key="line.key" class="bz-sumitem">
              <span class="thumb"><ProductImage :src="line.image" :name="line.name" alt="" /><em>{{ line.qty }}</em></span>
              <span>{{ line.name }}<small v-if="line.options">{{ optionText(line.options) }}</small></span>
              <b>{{ taka(line.price * line.qty) }}</b>
            </div>
          </div>

          <div class="bz-promo">
            <input v-model.trim="code" class="bz-input" :placeholder="$t('প্রোমো কোড থাকলে লিখুন')" :aria-label="$t('প্রোমো কোড')" @keydown.enter.prevent="applyPromo" />
            <button type="button" class="bz-btn outline sm" style="min-height: 44px" :disabled="!code || busy" @click="applyPromo">{{ $t("প্রয়োগ") }}</button>
          </div>
          <small v-if="promo.message" :class="promo.code ? 'bz-ok' : 'bz-error'" role="status">{{ promo.message }}</small>

          <div class="bz-sum-row"><span>{{ $t("পণ্যের দাম") }}</span><b>{{ taka(subtotal) }}</b></div>
          <div class="bz-sum-row"><span>{{ $t("ডেলিভারি চার্জ") }}</span><b>{{ area ? taka(area.delivery_charge) : $t("এলাকা বেছে নিন") }}</b></div>
          <div v-if="promo.discount" class="bz-sum-row good"><span>{{ $t("ছাড়") }}</span><b>-{{ taka(promo.discount) }}</b></div>
          <div class="bz-sum-row total"><span>{{ $t("সর্বমোট") }}</span><b>{{ taka(total) }}</b></div>

          <p v-if="error" class="bz-error" role="alert">{{ error }}</p>
          <button class="bz-btn lg block" :disabled="busy || !area"><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ busy ? $t("অর্ডার পাঠানো হচ্ছে…") : $t("অর্ডার নিশ্চিত করুন") }}</button>
          <div class="bz-trust">
            <div><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i> {{ $t("পণ্য হাতে পেয়ে টাকা দিন") }}</div>
            <div><i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $t("অর্ডারের পর আমরা ফোন করে নিশ্চিত করব") }}</div>
          </div>
        </aside>
      </form>
      </template>
    </div>
  </Shell>
</template>

<script setup>
import { computed, nextTick, onMounted, reactive, ref, watch } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import { t, locale } from "../../../Shared/i18n.js";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import ProductImage from "./Components/ProductImage.vue";
import Steps from "./Components/Steps.vue";
import { useFreshCart } from "./useFreshCart.js";
import { cart, csrfHeaders, taka } from "./cart.js";

const props = defineProps({ shop: Object, products: Array, areas: Array, geo: { type: Array, default: () => [] } });
const lines = computed(() => cart.state.lines);
const me = computed(() => usePage().props.customer || null);
const makeAccount = ref(false);
const optionText = (options) => Object.entries(options).map(([k, v]) => `${k}: ${v}`).join(", ");
const days = (value) => (value === null || value === undefined || value === "" ? "" : /^\d+$/.test(String(value)) ? t("{n} দিনের মধ্যে", { n: value }) : String(value));
const subtotal = cart.subtotal;
// Same fallback charges as PublicOrderController when the shop has no delivery areas
const areaList = computed(() =>
  props.areas?.length
    ? props.areas
    : [
        { id: null, area_name: t("ঢাকার ভেতরে"), delivery_charge: 60 },
        { id: null, area_name: t("ঢাকার বাইরে"), delivery_charge: 120 },
      ]
);
const picked = ref(areaList.value.length === 1 ? 0 : null);

// Division > district > station. The shop's delivery areas decide the charge: the most specific one that covers the place
// (a blank division / district / station on an area means "any").
const place = reactive({ division: "", district: "", station: "" });
const label = (row) => (locale.value === "bn" ? row.bn : row.name);
const districts = computed(() => props.geo.find((d) => d.name === place.division)?.districts ?? []);
const stations = computed(() => districts.value.find((d) => d.name === place.district)?.stations ?? []);
watch(() => place.division, () => Object.assign(place, { district: "", station: "" }));
watch(() => place.district, () => (place.station = ""));
const norm = (v) => String(v ?? "").trim().toLowerCase();
function matchArea() {
  if (!place.district) return null;
  if (!props.areas?.length) {
    // the shop has no delivery areas yet: same defaults as the server (Dhaka city 60, elsewhere 120)
    return { id: null, area_name: place.district === "Dhaka" ? t("ঢাকার ভেতরে") : t("ঢাকার বাইরে"), delivery_charge: place.district === "Dhaka" ? 60 : 120 };
  }
  let best = null;
  let score = -1;
  for (const a of props.areas) {
    let s = 0;
    let ok = true;
    for (const [field, value] of [["division", place.division], ["district", place.district], ["thana", place.station]]) {
      if (!norm(a[field])) continue;
      if (norm(a[field]) !== norm(value)) { ok = false; break; }
      s++;
    }
    if (ok && s > score) [best, score] = [a, s];
  }
  return best;
}
const area = computed(() => (props.geo.length ? matchArea() : picked.value === null ? null : areaList.value[picked.value]));
const form = reactive({ customer_name: "", customer_phone: "", delivery_address: "", special_notes: "", password: "" });

// A signed-in customer gets their saved details filled in (the place is set step by step: each choice resets the next one)
onMounted(async () => {
  const c = me.value;
  if (!c) return;
  Object.assign(form, { customer_name: c.name || "", customer_phone: c.phone || "", delivery_address: c.address || "" });
  if (!props.geo.length || !c.division) return;
  place.division = c.division;
  await nextTick();
  place.district = c.district || "";
  await nextTick();
  place.station = c.thana || "";
});
const code = ref("");
const promo = reactive({ code: "", discount: 0, message: "" });
const busy = ref(false);
const error = ref("");
const done = ref(null);
const total = computed(() => Math.max(0, subtotal.value + (area.value ? Number(area.value.delivery_charge) : 0) - promo.discount));

useFreshCart();
// The discount depends on the subtotal, so it has to be applied again
watch(subtotal, () => Object.assign(promo, { code: "", discount: 0, message: "" }));

async function post(path, body) {
  let res;
  try {
    // The order goes through the web route (not the stateless API) so the shop knows if a customer is signed in
    const url = path === "place-order" ? "/checkout/place-order" : `/api/v1/public/${path}`;
    res = await fetch(url, { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json", Accept: "application/json", "X-Lang": locale.value, ...csrfHeaders() }, body: JSON.stringify(body) });
  } catch {
    throw new Error(t("ইন্টারনেট সংযোগে সমস্যা। আবার চেষ্টা করুন।"));
  }
  const data = await res.json().catch(() => ({}));
  if (res.status === 419) throw new Error(t("পেজের সময় শেষ হয়ে গেছে। পেজ রিফ্রেশ করে আবার চেষ্টা করুন।"));
  if (!res.ok || data.status === "error") {
    const first = Object.values(data.errors || {})[0];
    throw new Error((Array.isArray(first) ? first[0] : null) || data.message || t("কিছু একটা ভুল হয়েছে, আবার চেষ্টা করুন।"));
  }
  return data;
}

async function applyPromo() {
  if (!code.value) return;
  busy.value = true;
  try {
    const data = await post("apply-promo", { code: code.value, subtotal: subtotal.value });
    Object.assign(promo, { code: data.code, discount: Number(data.discount), message: data.message });
  } catch (e) {
    Object.assign(promo, { code: "", discount: 0, message: e.message });
  } finally {
    busy.value = false;
  }
}

async function submit() {
  busy.value = true;
  error.value = "";
  try {
    done.value = await post("place-order", {
      ...form,
      create_account: !me.value && makeAccount.value,
      password: !me.value && makeAccount.value ? form.password : undefined,
      delivery_area_id: area.value.id,
      ...(props.geo.length ? { delivery_division: place.division, delivery_district: place.district, delivery_thana: place.station || null } : {}),
      shipping_charge: Number(area.value.delivery_charge),
      promo_code_used: promo.code || null,
      items: lines.value.map((l) => ({ product_id: l.id, quantity: l.qty, selected_attributes: l.options })),
    });
    cart.clear();
    window.scrollTo(0, 0);
    if (done.value.account && !me.value) router.reload({ only: ["customer"] });
  } catch (e) {
    error.value = e.message;
  } finally {
    busy.value = false;
  }
}
</script>
