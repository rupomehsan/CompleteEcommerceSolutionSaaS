<template>
  <aside class="bz-drawer right" :class="{ open }" role="dialog" aria-modal="true" :aria-label="$t('কার্ট')" :inert="open ? null : ''">
    <div class="bz-drawer-head">
      <h2>{{ $t("আপনার কার্ট") }} <span>({{ $t("{n}টি পণ্য", { n: cart.count.value }) }})</span></h2>
      <button ref="closeBtn" type="button" class="bz-ico" :aria-label="$t('কার্ট বন্ধ করুন')" @click="cart.close()"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>

    <div class="bz-drawer-body">
      <div v-if="!lines.length" class="bz-empty">
        <span class="bz-empty-ico"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
        <h2>{{ $t("কার্ট এখনো খালি") }}</h2>
        <p>{{ $t("পছন্দের পণ্য কার্টে যোগ করুন।") }}</p>
        <Link href="/shop" class="bz-btn outline" @click="cart.close()">{{ $t("কেনাকাটা শুরু করুন") }}</Link>
      </div>

      <ul v-else class="bz-minilines">
        <li v-for="line in lines" :key="line.key" class="bz-miniline">
          <Link :href="`/product/${line.slug}`" class="thumb" tabindex="-1" aria-hidden="true"><ProductImage :src="line.image" :name="line.name" alt="" /></Link>
          <div>
            <Link :href="`/product/${line.slug}`">{{ line.name }}</Link>
            <small v-if="line.options">{{ optionText(line.options) }}</small>
            <div class="q">
              <Quantity small :model-value="line.qty" @update:model-value="cart.setQty(line.key, $event)" />
              <span>× {{ taka(line.price) }}</span>
            </div>
          </div>
          <button type="button" class="x" :aria-label="$t('{name} সরান', { name: line.name })" @click="cart.remove(line.key)"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
        </li>
      </ul>
    </div>

    <div v-if="lines.length" class="bz-drawer-foot">
      <div class="row"><span>{{ $t("সাবটোটাল") }}</span><b>{{ taka(cart.subtotal.value) }}</b></div>
      <small>{{ $t("ডেলিভারি চার্জ চেকআউটে যোগ হবে।") }}</small>
      <Link href="/cart" class="bz-btn outline block">{{ $t("কার্ট দেখুন") }}</Link>
      <Link href="/checkout" class="bz-btn block">{{ $t("অর্ডার করুন") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></Link>
    </div>
  </aside>
</template>

<script setup>
import { computed, nextTick, ref, watch } from "vue";
import ProductImage from "./ProductImage.vue";
import Quantity from "./Quantity.vue";
import { cart, taka } from "../cart.js";

const lines = computed(() => cart.state.lines);
const open = computed(() => cart.state.drawer);
const closeBtn = ref(null);
const optionText = (options) => Object.entries(options).map(([k, v]) => `${k}: ${v}`).join(", ");

watch(open, (isOpen) => {
  if (isOpen) nextTick(() => closeBtn.value?.focus());
});
</script>
