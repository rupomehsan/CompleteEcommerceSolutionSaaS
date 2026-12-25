<template>
  <!-- Mobile: order button always in reach; hidden while the order form itself is on screen -->
  <transition name="lp-bar">
    <nav v-show="!formVisible" class="lp-orderbar" aria-label="অর্ডার">
      <button v-if="whatsappNumber" type="button" class="lp-orderbar-icon lp-orderbar-icon--wa" aria-label="WhatsApp" @click="store.openWhatsApp()">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
      </button>
      <a v-else-if="siteData.phone" :href="`tel:${siteData.phone}`" class="lp-orderbar-icon" aria-label="কল করুন">
        <i class="fa-solid fa-phone" aria-hidden="true"></i>
      </a>
      <button type="button" class="lp-orderbar-icon lp-orderbar-icon--ms" aria-label="Messenger" @click="store.openMessenger()">
        <i class="fa-brands fa-facebook-messenger" aria-hidden="true"></i>
      </button>
      <button type="button" class="lp-orderbar-cta" @click="store.goToOrder()">
        <span>অর্ডার করুন</span>
        <b v-if="product">৳{{ bn(product.price) }}</b>
      </button>
    </nav>
  </transition>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const store = useHomePageStore();
const { product, whatsappNumber, siteData, pageLoading } = storeToRefs(store);

const formVisible = ref(false);
let observer = null;

function watchForm() {
  const form = document.getElementById('orderForm');
  if (!form || observer || !('IntersectionObserver' in window)) return;
  observer = new IntersectionObserver(([entry]) => (formVisible.value = entry.isIntersecting), { threshold: 0.08 });
  observer.observe(form);
}

onMounted(() => setTimeout(watchForm, 0));
watch(pageLoading, (loading) => !loading && setTimeout(watchForm, 0));
onBeforeUnmount(() => observer?.disconnect());

const DIGITS = '০১২৩৪৫৬৭৮৯';
const bn = (v) => String(v ?? '').replace(/\d/g, (d) => DIGITS[d]);
</script>
