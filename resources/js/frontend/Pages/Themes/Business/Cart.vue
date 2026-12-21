<template>
  <Shell title="কার্ট">
    <div class="bz-wrap bz-section">
      <h1>আপনার কার্ট</h1>
      <div v-if="!lines.length" class="bz-empty">
        <p>কার্টে এখনো কিছু নেই।</p>
        <Link href="/shop" class="bz-btn">পণ্য দেখুন</Link>
      </div>

      <div v-else class="bz-two">
        <ul class="bz-lines">
          <li v-for="line in lines" :key="line.key">
            <img v-if="line.image" :src="url(line.image)" alt="" />
            <div>
              <Link :href="`/product/${line.slug}`">{{ line.name }}</Link>
              <small v-if="line.options">{{ Object.entries(line.options).map(([k, v]) => `${k}: ${v}`).join(", ") }}</small>
              <span>{{ taka(line.price) }}</span>
            </div>
            <Quantity :model-value="line.qty" @update:model-value="cart.setQty(line.key, $event)" />
            <b>{{ taka(line.price * line.qty) }}</b>
            <button type="button" class="bz-icon" :aria-label="`${line.name} সরান`" @click="cart.remove(line.key)"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
          </li>
        </ul>
        <aside class="bz-summary">
          <h2>মোট</h2>
          <p><span>পণ্যের দাম</span><b>{{ taka(subtotal) }}</b></p>
          <p class="bz-muted">ডেলিভারি চার্জ পরের ধাপে যোগ হবে।</p>
          <Link href="/checkout" class="bz-btn wide">অর্ডার করতে এগিয়ে যান</Link>
        </aside>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import Shell from "./Components/Shell.vue";
import Quantity from "./Components/Quantity.vue";
import { useFreshCart } from "./useFreshCart.js";
import { cart, taka, url } from "./cart.js";

defineProps({ shop: Object, products: Array });
const lines = computed(() => cart.state.lines);
const subtotal = cart.subtotal;
useFreshCart();
</script>
