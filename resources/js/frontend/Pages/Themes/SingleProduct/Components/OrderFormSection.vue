<template>
  <div class="order-form-section" id="orderForm">
    <div class="container">
      <div class="order-form-inner">
        <div class="of-title">{{ title }}</div>
        <div class="of-sub">{{ subtitle }}</div>

        <!-- Cart items box -->
        <div class="of-box">
          <div class="of-box-header">🛍 বাছাই করুন</div>
          <div class="of-box-body">
            <div v-if="productsLoading" class="of-loading">পণ্য লোড হচ্ছে…</div>

            <div v-else-if="menu.length === 0" class="of-empty-cart">
              <div class="of-empty-icon">🛒</div>
              <p>এই মুহূর্তে কোনো পণ্য পাওয়া যায়নি।</p>
            </div>

            <div v-else class="of-pick-list">
              <div
                v-for="item in menu"
                :key="item.id"
                class="of-pick-row"
                :class="{ 'of-pt-row--selected': !!cart[item.id] }"
              >
                <div class="of-pl-top">
                  <input
                    type="checkbox"
                    class="of-pt-checkbox"
                    :checked="!!cart[item.id]"
                    @change="store.toggleItem(item.id)"
                    :aria-label="`${item.name} নির্বাচন করুন`"
                  />
                  <div class="of-pt-thumb">
                    <img v-if="item.image" :src="item.image" :alt="item.name" class="of-pt-img" />
                    <span v-else class="of-pt-emoji">{{ item.emoji }}</span>
                  </div>
                  <span class="of-pt-name">{{ item.name }}</span>
                </div>

                <div class="of-pl-line">
                  <span class="of-pl-label">দাম</span>
                  <div class="of-pl-value">
                    <span v-if="item.oldPrice" class="of-pt-old-price">৳{{ item.oldPrice }}</span>
                    <span class="of-pt-cur-price">৳{{ item.price }}</span>
                  </div>
                </div>

                <div class="of-pl-line">
                  <span class="of-pl-label">পরিমাণ</span>
                  <div class="of-pl-value">
                    <div v-if="cart[item.id]" class="ofp-controls">
                      <button class="ofp-btn" @click="store.removeOne(item.id)">−</button>
                      <span class="ofp-num">{{ cart[item.id] }}</span>
                      <button class="ofp-btn" @click="store.addOne(item.id)">+</button>
                    </div>
                    <span v-else class="of-pt-noqty">—</span>
                  </div>
                </div>

                <div class="of-pl-line">
                  <span class="of-pl-label">সাবটোটাল</span>
                  <div class="of-pl-value of-pt-subtotal">
                    <span v-if="cart[item.id]">৳{{ item.price * cart[item.id] }}</span>
                    <span v-else class="of-pt-noqty">—</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Customer info -->
        <div class="of-row2">
          <div class="of-field">
            <label>নাম *</label>
            <input type="text" v-model="orderForm.name" placeholder="আপনার পূর্ণ নাম" />
          </div>
          <div class="of-field">
            <label>মোবাইল *</label>
            <input type="tel" v-model="orderForm.phone" placeholder="01XXXXXXXXX" />
          </div>
        </div>

        <div class="of-field of-full" style="margin-bottom: 16px">
          <label>ঠিকানা *</label>
          <textarea
            v-model="orderForm.address"
            placeholder="বাসার ঠিকানা, এলাকা, থানা…"
          ></textarea>
        </div>

        <div class="of-field of-full" style="margin-bottom: 16px">
          <label>বিশেষ নির্দেশনা (ঐচ্ছিক)</label>
          <input
            type="text"
            v-model="orderForm.notes"
            placeholder=""
          />
        </div>

        <!-- Promo Code -->
       
        <div
          v-if="promoMsg"
          class="of-promo-msg"
          :class="promoApplied ? 'promo-ok' : 'promo-err'"
        >
          {{ promoMsg }}
        </div>

        <!-- Shipping -->
        <div class="of-shipping">
          <span>🚚 ডেলিভারি এলাকা</span>
          <select v-model="ofShip">
            <option :value="null" disabled hidden>লোকেশন সিলেক্ট করুন</option>
            <option v-for="opt in shippingOptions" :key="opt.value" :value="opt.value">
              {{ opt.label }}
            </option>
          </select>
          <span class="of-ship-price">{{ ofShip == null ? '—' : `৳ ${ofShip}` }}</span>
        </div>

        <!-- Order Summary -->
        <div class="of-summary">
          <div class="of-sum-row">
            <span class="of-sum-label">আইটেম মোট</span>
            <span class="of-sum-value">৳ {{ cartTotal }}</span>
          </div>

          <div class="of-sum-row">
            <span class="of-sum-label">ডেলিভারি চার্জ</span>
            <span v-if="ofShip == null" class="of-sum-free">সিলেক্ট করুন</span>
            <span v-else-if="ofShip === 0" class="of-sum-free">
              <svg
                width="11"
                height="11"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="3"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <polyline points="20 6 9 17 4 12" />
              </svg>
              বিনামূল্যে
            </span>
            <span v-else class="of-sum-value">৳ {{ ofShip }}</span>
          </div>

         

          <div class="of-sum-divider"></div>

          <div class="of-sum-row of-sum-grand-row">
            <span class="of-sum-grand-label">সর্বমোট</span>
            <span class="of-sum-grand-amount">৳ {{ ofGrandTotal }}</span>
          </div>
        </div>

        <button class="of-submit" @click="store.ofSubmit()" :disabled="orderSubmitting">
          {{ orderSubmitting ? "⏳ অপেক্ষা করুন…" : "✅ অর্ডার নিশ্চিত করুন" }}
        </button>

        <div v-if="cartItems.length > 0" class="of-or-divider">
          <span class="of-or-line"></span>
          <span class="of-or-text">অথবা</span>
          <span class="of-or-line"></span>
        </div>

        <button
          v-if="cartItems.length > 0"
          class="of-wa-btn"
          @click="store.openWhatsApp()"
        >
          <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
            <path
              d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
            />
          </svg>
          WhatsApp এ অর্ডার করুন
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { storeToRefs } from "pinia";
import { useHomePageStore } from "../Store/index";

const store = useHomePageStore();
const {
  productsLoading,
  menu,
  cartItems,
  cart,
  cartTotal,
  orderForm,
  orderFormSettings,
  promoCode,
  promoLoading,
  promoApplied,
  promoMsg,
  promoDiscount,
  promoCodeApplied,
  ofShip,
  shippingOptions,
  ofGrandTotal,
  orderSubmitting,
} = storeToRefs(store);

const title = computed(() => orderFormSettings.value.title || "🛒 অর্ডার করুন");
const subtitle = computed(
  () => orderFormSettings.value.subtitle || "ক্যাশ অন ডেলিভারি · কোনো অগ্রিম পেমেন্ট নেই"
);
</script>
