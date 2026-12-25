<template>
  <Shell :title="$t('কার্ট')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('কার্ট') }]" />

    <div class="bz-wrap bz-section">
      <Steps :current="1" />
      <h1 class="bz-page-title">{{ $t("আপনার কার্ট") }}</h1>

      <div v-if="!lines.length" class="bz-empty">
        <span class="bz-empty-ico"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
        <h2>{{ $t("কার্টে এখনো কিছু নেই") }}</h2>
        <p>{{ $t("পছন্দের পণ্য কার্টে যোগ করে অর্ডার করুন।") }}</p>
        <Link href="/shop" class="bz-btn">{{ $t("পণ্য দেখুন") }}</Link>
      </div>

      <div v-else class="bz-two" style="margin-top: 26px">
        <div>
          <ul class="bz-lines">
            <li v-for="line in lines" :key="line.key" class="bz-line">
              <Link :href="`/product/${line.slug}`" class="thumb" tabindex="-1" aria-hidden="true"><ProductImage :src="line.image" :name="line.name" alt="" /></Link>
              <div class="info">
                <Link :href="`/product/${line.slug}`">{{ line.name }}</Link>
                <small v-if="line.options">{{ optionText(line.options) }}</small>
                <span>{{ taka(line.price) }}</span>
              </div>
              <div class="qty"><Quantity :model-value="line.qty" @update:model-value="cart.setQty(line.key, $event)" /></div>
              <b class="total">{{ taka(line.price * line.qty) }}</b>
              <button type="button" class="x" :aria-label="$t('{name} সরান', { name: line.name })" @click="cart.remove(line.key)"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
            </li>
          </ul>
          <div class="bz-cart-foot">
            <Link href="/shop" class="bz-link"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ $t("কেনাকাটা চালিয়ে যান") }}</Link>
            <button type="button" class="bz-link" style="color: var(--muted)" @click="cart.clear()">{{ $t("কার্ট খালি করুন") }}</button>
          </div>
        </div>

        <aside class="bz-summary">
          <h2>{{ $t("অর্ডারের সারাংশ") }}</h2>
          <div class="bz-sum-row"><span>{{ $t("পণ্যের দাম ({n}টি)", { n: cart.count.value }) }}</span><b>{{ taka(subtotal) }}</b></div>
          <div class="bz-sum-row"><span>{{ $t("ডেলিভারি চার্জ") }}</span><span class="bz-muted">{{ $t("পরের ধাপে") }}</span></div>
          <div class="bz-sum-row total"><span>{{ $t("সাবটোটাল") }}</span><b>{{ taka(subtotal) }}</b></div>
          <Link href="/checkout" class="bz-btn lg block">{{ $t("অর্ডার করতে এগিয়ে যান") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></Link>
          <div class="bz-trust">
            <div><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i> {{ $t("পণ্য হাতে পেয়ে টাকা দিন (ক্যাশ অন ডেলিভারি)") }}</div>
            <div><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ $t("আপনার তথ্য নিরাপদ থাকে") }}</div>
          </div>
        </aside>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import ProductImage from "./Components/ProductImage.vue";
import Quantity from "./Components/Quantity.vue";
import Steps from "./Components/Steps.vue";
import { useFreshCart } from "./useFreshCart.js";
import { cart, taka } from "./cart.js";

defineProps({ shop: Object, products: Array });
const lines = computed(() => cart.state.lines);
const subtotal = cart.subtotal;
const optionText = (options) => Object.entries(options).map(([k, v]) => `${k}: ${v}`).join(", ");
useFreshCart();
</script>
