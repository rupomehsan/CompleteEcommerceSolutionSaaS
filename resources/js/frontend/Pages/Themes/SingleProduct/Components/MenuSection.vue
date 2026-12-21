<template>
  <div class="menu-section">
    <div class="container">
      <div class="section-title">🍴 আমাদের মেনু</div>

      <!-- Skeleton while loading -->
      <div class="menu-grid" v-if="productsLoading">
        <div v-for="n in 6" :key="n" class="food-card sk-card">
          <div class="food-card-img sk-img"></div>
          <div class="food-card-body">
            <div class="sk-line sk-w70"></div>
            <div class="sk-line sk-w100 sk-mt6"></div>
            <div class="sk-line sk-w40 sk-mt10"></div>
          </div>
        </div>
      </div>

      <!-- Actual menu grid -->
      <div class="menu-grid" v-else>
        <div v-if="filteredMenu.length === 0" class="no-products">
          <p>এই ক্যাটাগরিতে কোনো পণ্য পাওয়া যায়নি।</p>
        </div>
        <div v-for="item in visibleItems" :key="item.id" class="food-card">
          <div class="food-card-img" :style="{ background: item.bg }">
            <div v-if="item.badge" class="badge">{{ item.badge }}</div>
            <img v-if="item.image" :src="item.image" :alt="item.name" class="food-img-cover" />
            <span v-else class="food-emoji">{{ item.emoji }}</span>
          </div>
          <div class="food-card-body">
            <div class="food-name">{{ item.name }}</div>
            <div class="food-desc">{{ item.desc }}</div>
            <div class="food-footer">
              <div class="food-price-wrap">
                <span v-if="item.oldPrice" class="food-old-price">৳{{ item.oldPrice }}</span>
                <span class="food-price">৳{{ item.price }}</span>
              </div>
              <button v-if="!cart[item.id]" class="add-btn" @click="store.addOne(item.id)" title="কার্টে যোগ করুন">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                  <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
              </button>
              <div v-else class="item-counter">
                <button class="counter-btn counter-btn--minus" @click="store.removeOne(item.id)">−</button>
                <span class="counter-num">{{ cart[item.id] }}</span>
                <button class="counter-btn counter-btn--plus" @click="store.addOne(item.id)">+</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination Controls -->
      <div v-if="!productsLoading && filteredMenu.length > 10" class="menu-pagination" ref="paginationRef">

        <!-- Progress bar -->
        <div class="mpag-track">
          <div class="mpag-fill" :style="{ width: progressPercent + '%' }"></div>
        </div>
        <p class="mpag-label">
          <strong>{{ Math.min(visibleCount, filteredMenu.length) }}</strong> / {{ filteredMenu.length }} টি পণ্য দেখাচ্ছে
        </p>

        <!-- Buttons -->
        <div class="mpag-actions">
          <button v-if="visibleCount > 10" class="mpag-btn mpag-btn--less" @click="showLess">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="18 15 12 9 6 15"/>
            </svg>
            কম দেখুন
          </button>
          <button v-if="visibleCount < filteredMenu.length" class="mpag-btn mpag-btn--more" @click="visibleCount += 10">
            আরো দেখুন
            <span class="mpag-badge">+{{ Math.min(10, filteredMenu.length - visibleCount) }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="6 9 12 15 18 9"/>
            </svg>
          </button>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const store = useHomePageStore();
const { productsLoading, cart, filteredMenu } = storeToRefs(store);

const visibleCount  = ref(10);
const paginationRef = ref(null);

const visibleItems    = computed(() => filteredMenu.value.slice(0, visibleCount.value));
const progressPercent = computed(() =>
  filteredMenu.value.length
    ? Math.min((visibleCount.value / filteredMenu.value.length) * 100, 100)
    : 0
);

function showLess() {
  visibleCount.value = 10;
  // scroll back to the top of the menu section smoothly
  const section = paginationRef.value?.closest?.('.menu-section');
  if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

watch(filteredMenu, () => { visibleCount.value = 10; });
</script>
