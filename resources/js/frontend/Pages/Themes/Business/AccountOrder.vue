<template>
  <Shell :title="`${$t('অর্ডার')} #${order.number}`">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('আমার অ্যাকাউন্ট'), href: '/account' }, { label: $t('আমার অর্ডার'), href: '/account/orders' }, { label: '#' + order.number }]" />
    <div class="bz-wrap bz-section bz-acc">
      <AccountNav />
      <div class="bz-acc-main">
        <OrderView :order="order">
          <div v-if="order.can_cancel" class="bz-ov-cancel">
            <p v-if="$page.props.errors?.cancel" class="bz-error" role="alert">{{ $page.props.errors.cancel }}</p>
            <button type="button" class="bz-btn outline sm" @click="cancel"><i class="fa-solid fa-ban" aria-hidden="true"></i> {{ $t("অর্ডার বাতিল করুন") }}</button>
          </div>
        </OrderView>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { router } from "@inertiajs/vue3";
import { t } from "../../../Shared/i18n.js";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import AccountNav from "./Components/AccountNav.vue";
import OrderView from "./Components/OrderView.vue";

const props = defineProps({ shop: Object, order: Object });
const cancel = () => confirm(t("এই অর্ডারটি বাতিল করতে চান?")) && router.post(`/account/orders/${props.order.number}/cancel`, {}, { preserveScroll: true });
</script>
