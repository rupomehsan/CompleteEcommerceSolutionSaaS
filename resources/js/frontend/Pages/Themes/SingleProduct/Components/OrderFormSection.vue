<template>
  <section class="lp-order" id="orderForm">
    <div class="container">
      <!-- Thank-you panel -->
      <div v-if="orderDone" class="lp-thanks" role="status">
        <div class="lp-thanks-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></div>
        <h2>ধন্যবাদ{{ orderDone.name ? `, ${orderDone.name}` : '' }}! আপনার অর্ডার হয়েছে।</h2>
        <p>অর্ডার নম্বর <b>{{ orderDone.number }}</b> · মোট <b>৳{{ bn(orderDone.total) }}</b></p>
        <p class="lp-thanks-note">
          খুব শীঘ্রই <b>{{ orderDone.phone }}</b> নম্বরে কল করে অর্ডার কনফার্ম করা হবে। প্রোডাক্ট হাতে পেয়ে টাকা দেবেন।
        </p>
        <div class="lp-thanks-actions">
          <button v-if="whatsappNumber" type="button" class="lp-btn lp-btn--ghost" @click="store.openWhatsApp()">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp এ যোগাযোগ
          </button>
          <button type="button" class="lp-btn lp-btn--primary" @click="store.newOrder()">আরেকটি অর্ডার করুন</button>
        </div>
      </div>

      <template v-else>
        <div class="lp-section-head">
          <span class="lp-kicker"><i class="fa-solid fa-lock" aria-hidden="true"></i> নিরাপদ অর্ডার</span>
          <h2 class="lp-section-title">{{ title }}</h2>
          <p class="lp-section-sub">{{ subtitle }}</p>
        </div>

        <form class="lp-order-grid" novalidate @submit.prevent="store.ofSubmit()">
          <!-- Left: customer details -->
          <div class="lp-card lp-order-form">
            <h3 class="lp-card-title"><span class="lp-step">১</span> আপনার তথ্য দিন</h3>

            <label class="lp-field">
              <span>আপনার নাম <em>*</em></span>
              <div class="lp-input"><i class="fa-regular fa-user" aria-hidden="true"></i>
                <input v-model="orderForm.name" type="text" placeholder="পূর্ণ নাম লিখুন" autocomplete="name" required />
              </div>
            </label>

            <label class="lp-field">
              <span>মোবাইল নম্বর <em>*</em></span>
              <div class="lp-input"><i class="fa-solid fa-mobile-screen" aria-hidden="true"></i>
                <input v-model="orderForm.phone" type="tel" inputmode="numeric" maxlength="14" placeholder="01XXXXXXXXX" autocomplete="tel" required />
              </div>
            </label>

            <label class="lp-field">
              <span>সম্পূর্ণ ঠিকানা <em>*</em></span>
              <div class="lp-input lp-input--area"><i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <textarea v-model="orderForm.address" rows="3" placeholder="বাসা/রোড, এলাকা, থানা, জেলা" autocomplete="street-address" required></textarea>
              </div>
            </label>

            <div class="lp-field">
              <span>ডেলিভারি এলাকা <em>*</em></span>
              <div class="lp-ship">
                <label v-for="opt in shippingOptions" :key="opt.label" class="lp-ship-opt" :class="{ active: ofShip === opt.value }">
                  <input v-model="ofShip" type="radio" name="ship" :value="opt.value" />
                  <span class="lp-ship-dot" aria-hidden="true"></span>
                  <span class="lp-ship-name">{{ areaName(opt.label) }}</span>
                  <b>{{ opt.value === 0 ? 'ফ্রি' : `৳${bn(opt.value)}` }}</b>
                </label>
              </div>
            </div>

            <label class="lp-field">
              <span>বিশেষ নির্দেশনা <small>(ঐচ্ছিক)</small></span>
              <div class="lp-input"><i class="fa-regular fa-note-sticky" aria-hidden="true"></i>
                <input v-model="orderForm.notes" type="text" placeholder="যেমন: বিকেলে ডেলিভারি দিন" />
              </div>
            </label>
          </div>

          <!-- Right: product + summary -->
          <div class="lp-card lp-order-summary">
            <h3 class="lp-card-title"><span class="lp-step">২</span> আপনার অর্ডার</h3>

            <div v-if="productsLoading" class="lp-muted">প্রোডাক্ট লোড হচ্ছে…</div>
            <div v-else-if="menu.length === 0" class="lp-muted">এই মুহূর্তে কোনো প্রোডাক্ট নেই।</div>

            <div v-else class="lp-items">
              <div v-for="item in menu" :key="item.id" class="lp-item" :class="{ selected: !!cart[item.id] }">
                <label class="lp-item-check">
                  <input type="checkbox" :checked="!!cart[item.id]" :aria-label="`${item.name} নির্বাচন করুন`" @change="store.toggleItem(item.id)" />
                </label>
                <div class="lp-item-thumb">
                  <img v-if="item.image" :src="item.image" :alt="item.name" />
                  <i v-else class="fa-solid fa-box" aria-hidden="true"></i>
                </div>
                <div class="lp-item-info">
                  <div class="lp-item-name">{{ item.name }}</div>
                  <div class="lp-item-price">
                    ৳{{ bn(item.price) }}
                    <s v-if="item.oldPrice">৳{{ bn(item.oldPrice) }}</s>
                  </div>
                </div>
                <div v-if="cart[item.id]" class="lp-qty" role="group" aria-label="পরিমাণ">
                  <button type="button" aria-label="কমান" @click="store.removeOne(item.id)"><i class="fa-solid fa-minus"></i></button>
                  <span>{{ bn(cart[item.id]) }}</span>
                  <button type="button" aria-label="বাড়ান" @click="store.addOne(item.id)"><i class="fa-solid fa-plus"></i></button>
                </div>
              </div>
            </div>

            <div v-if="promoMsg" class="lp-promo-msg" :class="promoApplied ? 'ok' : 'err'">{{ promoMsg }}</div>

            <dl class="lp-sum">
              <div><dt>প্রোডাক্টের দাম</dt><dd>৳{{ bn(cartTotal) }}</dd></div>
              <div><dt>ডেলিভারি চার্জ</dt><dd>{{ ofShip == null ? 'এলাকা বাছুন' : ofShip === 0 ? 'ফ্রি' : `৳${bn(ofShip)}` }}</dd></div>
              <div v-if="promoDiscount > 0" class="lp-sum-discount"><dt>ছাড়</dt><dd>−৳{{ bn(promoDiscount) }}</dd></div>
              <div class="lp-sum-total"><dt>সর্বমোট</dt><dd>৳{{ bn(ofGrandTotal) }}</dd></div>
            </dl>

            <button type="submit" class="lp-btn lp-btn--primary lp-btn--lg lp-btn--block" :disabled="orderSubmitting">
              <span v-if="orderSubmitting" class="lp-spinner" aria-hidden="true"></span>
              <i v-else class="fa-solid fa-circle-check" aria-hidden="true"></i>
              {{ orderSubmitting ? 'অর্ডার হচ্ছে…' : `অর্ডার কনফার্ম করুন · ৳${bn(ofGrandTotal)}` }}
            </button>
            <p class="lp-order-assure"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> কোনো অগ্রিম টাকা লাগবে না, প্রোডাক্ট হাতে পেয়ে টাকা দিন</p>

            <template v-if="whatsappNumber">
              <div class="lp-or"><span>অথবা</span></div>
              <button type="button" class="lp-btn lp-btn--wa lp-btn--block" @click="store.openWhatsApp()">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp এ অর্ডার করুন
              </button>
            </template>
          </div>
        </form>
      </template>
    </div>
  </section>
</template>

<script setup>
import { computed } from "vue";
import { storeToRefs } from "pinia";
import { useHomePageStore } from "../Store/index";

const store = useHomePageStore();
const {
  productsLoading, menu, cart, cartTotal, orderForm, orderFormSettings, promoApplied, promoMsg, promoDiscount,
  ofShip, shippingOptions, ofGrandTotal, orderSubmitting, orderDone, whatsappNumber,
} = storeToRefs(store);

// Admin titles may still carry an emoji from the old design; the new layout has its own icons
const clean = (text) => String(text || "").replace(/^[\p{Extended_Pictographic}\uFE0F\s]+/u, "").trim();
const title = computed(() => clean(orderFormSettings.value.title) || "অর্ডার করতে নিচের ফর্মটি পূরণ করুন");
const subtitle = computed(() => orderFormSettings.value.subtitle || "ক্যাশ অন ডেলিভারি · কোনো অগ্রিম পেমেন্ট নেই");

// "ঢাকার ভেতরে — ৳ ৬০" → "ঢাকার ভেতরে"
const areaName = (label) => String(label).split(/\s+—\s+/)[0];

const DIGITS = "০১২৩৪৫৬৭৮৯";
const bn = (v) => String(v ?? "").replace(/\d/g, (d) => DIGITS[d]);
</script>
