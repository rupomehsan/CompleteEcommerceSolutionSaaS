<template>
  <Shell title="চেকআউট">
    <div class="bz-wrap bz-section">
      <div v-if="done" class="bz-empty" role="status">
        <h1>অর্ডার হয়ে গেছে, ধন্যবাদ!</h1>
        <p>অর্ডার নম্বর <b>{{ done.order_number }}</b>, মোট {{ taka(done.total_amount) }}। নিশ্চিত করতে আমরা ফোন করব।</p>
        <Link href="/shop" class="bz-btn">আরও কেনাকাটা করুন</Link>
      </div>

      <div v-else-if="!lines.length" class="bz-empty">
        <h1>চেকআউট</h1>
        <p>কার্টে এখনো কিছু নেই।</p>
        <Link href="/shop" class="bz-btn">পণ্য দেখুন</Link>
      </div>

      <form v-else class="bz-two" @submit.prevent="submit">
        <div>
          <h1>চেকআউট</h1>
          <div class="bz-fields">
            <label>নাম <input v-model.trim="form.customer_name" name="customer_name" required maxlength="255" autocomplete="name" /></label>
            <label>মোবাইল নম্বর <input v-model.trim="form.customer_phone" name="customer_phone" required type="tel" inputmode="tel" pattern="(\+?88)?01[3-9][0-9]{8}" title="১১ সংখ্যার মোবাইল নম্বর, যেমন 01712345678" autocomplete="tel" /></label>
            <label class="full">পুরো ঠিকানা <textarea v-model.trim="form.delivery_address" name="delivery_address" required rows="3" autocomplete="street-address"></textarea></label>
            <fieldset class="full bz-areas">
              <legend>ডেলিভারি এলাকা</legend>
              <label v-for="(a, i) in areaList" :key="i" :class="{ on: picked === i }"><input v-model="picked" type="radio" name="area" :value="i" required /> {{ a.area_name }} <b>{{ taka(a.delivery_charge) }}</b></label>
            </fieldset>
            <label class="full">বিশেষ নির্দেশনা (না দিলেও চলবে) <textarea v-model.trim="form.special_notes" rows="2"></textarea></label>
          </div>
        </div>

        <aside class="bz-summary">
          <h2>আপনার অর্ডার</h2>
          <p v-for="line in lines" :key="line.key"><span>{{ line.name }} × {{ line.qty }}</span><b>{{ taka(line.price * line.qty) }}</b></p>
          <hr />
          <div class="bz-promo">
            <input v-model.trim="code" placeholder="প্রোমো কোড" aria-label="প্রোমো কোড" @keydown.enter.prevent="applyPromo" />
            <button type="button" class="bz-btn small ghost" :disabled="!code || busy" @click="applyPromo">প্রয়োগ</button>
          </div>
          <small v-if="promo.message" :class="promo.code ? 'bz-ok' : 'bz-error'" role="status">{{ promo.message }}</small>
          <p><span>পণ্যের দাম</span><b>{{ taka(subtotal) }}</b></p>
          <p><span>ডেলিভারি</span><b>{{ area ? taka(area.delivery_charge) : "এলাকা বেছে নিন" }}</b></p>
          <p v-if="promo.discount"><span>ছাড়</span><b>-{{ taka(promo.discount) }}</b></p>
          <p class="bz-grand"><span>সর্বমোট</span><b>{{ taka(total) }}</b></p>
          <p v-if="error" class="bz-error" role="alert">{{ error }}</p>
          <button class="bz-btn wide" :disabled="busy">{{ busy ? "অর্ডার পাঠানো হচ্ছে" : "অর্ডার নিশ্চিত করুন" }}</button>
          <p class="bz-muted">পণ্য হাতে পেয়ে টাকা দেবেন (ক্যাশ অন ডেলিভারি)।</p>
        </aside>
      </form>
    </div>
  </Shell>
</template>

<script setup>
import { computed, reactive, ref, watch } from "vue";
import Shell from "./Components/Shell.vue";
import { useFreshCart } from "./useFreshCart.js";
import { cart, taka } from "./cart.js";

const props = defineProps({ shop: Object, products: Array, areas: Array });
const lines = computed(() => cart.state.lines);
const subtotal = cart.subtotal;
// Same fallback charges as PublicOrderController when the shop has no delivery areas
const areaList = computed(() =>
  props.areas?.length
    ? props.areas
    : [
        { id: null, area_name: "ঢাকার ভেতরে", delivery_charge: 60 },
        { id: null, area_name: "ঢাকার বাইরে", delivery_charge: 120 },
      ]
);
const picked = ref(areaList.value.length === 1 ? 0 : null);
const area = computed(() => (picked.value === null ? null : areaList.value[picked.value]));
const form = reactive({ customer_name: "", customer_phone: "", delivery_address: "", special_notes: "" });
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
    res = await fetch(`/api/v1/public/${path}`, { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, body: JSON.stringify(body) });
  } catch {
    throw new Error("ইন্টারনেট সংযোগে সমস্যা। আবার চেষ্টা করুন।");
  }
  const data = await res.json().catch(() => ({}));
  if (!res.ok || data.status === "error") {
    const first = Object.values(data.errors || {})[0];
    throw new Error((Array.isArray(first) ? first[0] : null) || data.message || "কিছু একটা ভুল হয়েছে, আবার চেষ্টা করুন।");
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
      delivery_area_id: area.value.id,
      shipping_charge: Number(area.value.delivery_charge),
      promo_code_used: promo.code || null,
      items: lines.value.map((l) => ({ product_id: l.id, quantity: l.qty, selected_attributes: l.options })),
    });
    cart.clear();
    window.scrollTo(0, 0);
  } catch (e) {
    error.value = e.message;
  } finally {
    busy.value = false;
  }
}
</script>
