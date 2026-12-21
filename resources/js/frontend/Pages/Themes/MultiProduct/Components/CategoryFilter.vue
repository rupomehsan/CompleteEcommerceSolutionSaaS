<template>
  <div class="menu-filters">
    <div class="container">

      <!-- ── Parent category row ── -->
      <div class="cat-scroll-wrap" :class="{ 'has-more': showParentArrow }">
        <div class="filters-bar" ref="parentBarRef" @scroll="onParentScroll">
          <button
            class="filter-btn"
            :class="{ active: currentCategory === 'all' }"
            @click="onAllClick"
          >সব</button>

          <button
            v-for="cat in categories"
            :key="cat.id"
            class="filter-btn"
            :class="{ active: activeParentId === cat.id || (currentCategory === cat.id && !activeParentId) }"
            @click="onParentClick(cat.id)"
          >
            {{ cat.name }}
            <span v-if="hasChildren(cat.id)" class="cat-chevron">›</span>
          </button>
        </div>

        <transition name="cat-arrow-fade">
          <button v-if="showParentArrow" class="cat-next-btn" @click="scrollParentNext" aria-label="আরো ক্যাটাগরি">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="9 18 15 12 9 6"/>
            </svg>
          </button>
        </transition>
      </div>

      <!-- ── Sub-category row (visible when a parent with children is active) ── -->
      <transition name="submenu-slide">
        <div
          v-if="activeParentId && hasChildren(activeParentId)"
          class="cat-scroll-wrap sub-cat-wrap"
          :class="{ 'has-more': showChildArrow }"
        >
          <div class="filters-bar sub-filters-bar" ref="childBarRef" @scroll="onChildScroll">
            <!-- "All" for this parent -->
            <button
              class="filter-btn sub-filter-btn"
              :class="{ active: String(currentCategory) === String(activeParentId) }"
              @click="store.setCategory(activeParentId)"
            >সব</button>

            <button
              v-for="child in childCategoriesMap[activeParentId]"
              :key="child.id"
              class="filter-btn sub-filter-btn"
              :class="{ active: String(currentCategory) === String(child.id) }"
              @click="store.setCategory(child.id)"
            >{{ child.name }}</button>
          </div>

          <transition name="cat-arrow-fade">
            <button v-if="showChildArrow" class="cat-next-btn" @click="scrollChildNext" aria-label="আরো সাব-ক্যাটাগরি">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
              </svg>
            </button>
          </transition>
        </div>
      </transition>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick, watch } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const store = useHomePageStore();
const { categories, currentCategory, activeParentId, childCategoriesMap } = storeToRefs(store);

const parentBarRef    = ref(null);
const childBarRef     = ref(null);
const showParentArrow = ref(false);
const showChildArrow  = ref(false);

function hasChildren(parentId) {
  const children = childCategoriesMap.value?.[parentId];
  return Array.isArray(children) && children.length > 0;
}

function checkParentScroll() {
  const el = parentBarRef.value;
  if (!el) return;
  showParentArrow.value = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
}

function checkChildScroll() {
  const el = childBarRef.value;
  if (!el) return;
  showChildArrow.value = el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
}

function scrollParentNext() { parentBarRef.value?.scrollBy({ left: 180, behavior: 'smooth' }); }
function scrollChildNext()  { childBarRef.value?.scrollBy({ left: 180, behavior: 'smooth' }); }
function onParentScroll()   { checkParentScroll(); }
function onChildScroll()    { checkChildScroll(); }

function onAllClick() {
  store.setCategory('all');
}

function onParentClick(parentId) {
  // Toggle: clicking an already-active parent collapses the sub-menu
  if (activeParentId.value === parentId) {
    store.setCategory('all');
  } else {
    store.setParentCategory(parentId);
  }
}

const handleResize = () => { checkParentScroll(); checkChildScroll(); };

onMounted(() => {
  nextTick(checkParentScroll);
  window.addEventListener('resize', handleResize);
});

onUnmounted(() => {
  window.removeEventListener('resize', handleResize);
});

watch(categories,     () => nextTick(checkParentScroll));
watch(activeParentId, () => nextTick(checkChildScroll));
</script>

<style scoped>
.sub-cat-wrap {
  margin-top: 4px;
  border-top: 1px solid rgba(0, 0, 0, 0.06);
  padding-top: 4px;
}

.sub-filters-bar {
  padding: 4px 0 6px;
}

.sub-filter-btn {
  font-size: 0.78rem !important;
  padding: 4px 12px !important;
  opacity: 0.88;
}

.cat-chevron {
  margin-left: 3px;
  font-size: 0.85em;
  opacity: 0.6;
}

/* Sub-menu slide-down animation */
.submenu-slide-enter-active {
  transition: all 0.22s ease;
  overflow: hidden;
}
.submenu-slide-leave-active {
  transition: all 0.18s ease;
  overflow: hidden;
}
.submenu-slide-enter-from,
.submenu-slide-leave-to {
  opacity: 0;
  max-height: 0;
  transform: translateY(-4px);
}
.submenu-slide-enter-to,
.submenu-slide-leave-from {
  opacity: 1;
  max-height: 80px;
  transform: translateY(0);
}
</style>
