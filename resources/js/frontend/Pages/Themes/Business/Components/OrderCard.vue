<template>
  <Link :href="`/account/orders/${order.number}`" class="bz-ordcard">
    <span class="thumb"><ProductImage :src="order.image" :name="order.name || ''" alt="" /></span>
    <span class="meta">
      <b>#{{ order.number }}</b>
      <small>{{ date(order.date) }} · {{ $t("{n}টি পণ্য", { n: order.items }) }}</small>
      <span v-if="order.name" class="nm">{{ order.name }}</span>
    </span>
    <span class="end"><OrderBadge :status="order.status" /><b>{{ taka(order.total) }}</b></span>
  </Link>
</template>

<script setup>
import ProductImage from "./ProductImage.vue";
import OrderBadge from "./OrderBadge.vue";
import { taka, date } from "../cart.js";

defineProps({ order: { type: Object, required: true } });
</script>
