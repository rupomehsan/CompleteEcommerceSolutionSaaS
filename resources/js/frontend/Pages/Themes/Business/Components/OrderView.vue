<template>
  <div class="bz-orderview">
    <div class="bz-ov-head">
      <div>
        <h1>{{ $t("অর্ডার") }} #{{ order.number }}</h1>
        <small>{{ date(order.date) }}</small>
      </div>
      <OrderBadge :status="order.status" />
    </div>

    <section class="bz-ov-card">
      <h2>{{ $t("অর্ডারের অবস্থা") }}</h2>
      <OrderTimeline :steps="order.timeline" :current="order.status" />
    </section>

    <section class="bz-ov-card">
      <h2>{{ $t("পণ্য") }}</h2>
      <div v-for="(i, k) in order.items_list" :key="k" class="bz-ov-item">
        <span class="thumb"><ProductImage :src="i.image" :name="i.name" alt="" /></span>
        <span class="nm">
          <Link v-if="i.slug" :href="`/product/${i.slug}`">{{ i.name }}</Link><template v-else>{{ i.name }}</template>
          <small v-if="i.options">{{ optionText(i.options) }}</small>
          <small>{{ taka(i.price) }} × {{ i.qty }}</small>
        </span>
        <b>{{ taka(i.total) }}</b>
      </div>
      <div class="bz-sum-row"><span>{{ $t("পণ্যের দাম") }}</span><b>{{ taka(order.subtotal) }}</b></div>
      <div class="bz-sum-row"><span>{{ $t("ডেলিভারি চার্জ") }}</span><b>{{ taka(order.shipping) }}</b></div>
      <div v-if="order.discount" class="bz-sum-row good"><span>{{ $t("ছাড়") }}</span><b>-{{ taka(order.discount) }}</b></div>
      <div class="bz-sum-row total"><span>{{ $t("সর্বমোট") }}</span><b>{{ taka(order.total) }}</b></div>
    </section>

    <section class="bz-ov-card">
      <h2>{{ $t("ডেলিভারির ঠিকানা") }}</h2>
      <p class="addr"><b>{{ order.name_to }}</b><template v-if="order.phone"> · {{ order.phone }}</template><template v-if="order.address"><br />{{ order.address }}</template><template v-if="order.place"><br /><span>{{ order.place }}</span></template></p>
      <p class="pay"><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i> {{ $t("ক্যাশ অন ডেলিভারি") }}</p>
      <p v-if="order.note" class="note">{{ $t("আপনার নোট:") }} {{ order.note }}</p>
    </section>

    <slot />
  </div>
</template>

<script setup>
import OrderBadge from "./OrderBadge.vue";
import OrderTimeline from "./OrderTimeline.vue";
import ProductImage from "./ProductImage.vue";
import { taka, date } from "../cart.js";

defineProps({ order: { type: Object, required: true } });
const optionText = (options) => Object.entries(options).map(([k, v]) => `${k}: ${v}`).join(", ");
</script>
