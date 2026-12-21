<template>
  <div class="overlay" :class="{ open: cartOpen }" @click="store.closeCart()"></div>

  <div class="cart-drawer" :class="{ open: cartOpen }">
    <div class="cart-header">
      <h2>🛒 আপনার কার্ট</h2>
      <button class="close-btn" @click="store.closeCart()">✕</button>
    </div>

    <div class="cart-body">
      <div v-if="cartItems.length === 0" class="cart-empty">
        <div class="empty-icon">🛒</div>
        <p>কার্ট খালি আছে<br>মেনু থেকে আইটেম যোগ করুন</p>
      </div>
      <div v-for="item in cartItems" :key="item.cartKey" class="cart-item">
        <div class="cart-item-thumb">
          <img v-if="item.image" :src="item.image" :alt="item.name" class="cart-item-img" />
          <span v-else class="cart-item-emoji">{{ item.emoji }}</span>
        </div>
        <div class="cart-item-info">
          <div class="cart-item-name">{{ item.name }}</div>
          <div v-if="item.selectedAttributes" class="cart-item-options">
            {{ Object.entries(item.selectedAttributes).map(([name, value]) => `${name}: ${value}`).join(' • ') }}
          </div>
          <div class="cart-item-price">৳{{ item.price }} × {{ item.quantity }} = ৳{{ item.price * item.quantity }}</div>
        </div>
        <div class="cart-item-controls">
          <button class="ci-btn" @click="store.removeOne(item.cartKey)">−</button>
          <span class="ci-num">{{ item.quantity }}</span>
          <button class="ci-btn" @click="store.addOne(item.id, item.selectedAttributes || {})">+</button>
        </div>
      </div>
    </div>

    <div class="cart-footer">
      <div class="cart-summary">

        <!-- Item Total -->
        <div class="cs-row">
          <span class="cs-label">আইটেম মোট</span>
          <span class="cs-value">৳{{ cartTotal }}</span>
        </div>

        <!-- Delivery Charge -->
        <div class="cs-row">
          <span class="cs-label">ডেলিভারি চার্জ</span>
          <span v-if="ofShip === 0" class="cs-free">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            বিনামূল্যে
          </span>
          <span v-else class="cs-value">৳{{ ofShip }}</span>
        </div>

        <!-- Promo Discount (only if applied) -->
        <div v-if="promoDiscount > 0" class="cs-row">
          <span class="cs-label cs-label--promo">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            প্রোমো ছাড়
          </span>
          <span class="cs-value cs-value--discount">−৳{{ promoDiscount }}</span>
        </div>

        <!-- Dashed divider before grand total -->
        <div class="cs-divider cs-divider--dashed"></div>

        <!-- Grand Total -->
        <div class="cs-row cs-grand-row">
          <span class="cs-grand-label">সর্বমোট</span>
          <span class="cs-grand-amount">৳{{ ofGrandTotal }}</span>
        </div>

      </div>
      <!-- <button class="checkout-btn" :disabled="cartItems.length === 0 || orderSubmitting" @click="store.drawerCheckout()">
        {{ orderSubmitting ? '⏳ অপেক্ষা করুন…' : '✅ অর্ডার নিশ্চিত করুন' }}
      </button> -->
      <button class="checkout-btn-wa" :disabled="cartItems.length === 0" @click="store.openWhatsApp()">
        <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        WhatsApp এ অর্ডার করুন
      </button>
    </div>
  </div>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const store = useHomePageStore();
const { cartOpen, cartItems, cartTotal, ofShip, ofGrandTotal, promoDiscount, orderSubmitting } = storeToRefs(store);
</script>
