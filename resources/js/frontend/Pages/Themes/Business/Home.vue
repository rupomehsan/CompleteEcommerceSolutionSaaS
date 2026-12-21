<template>
  <Shell>
    <section class="bz-hero">
      <div class="bz-wrap bz-hero-grid" :class="{ alone: !hero?.background_image }">
        <div>
          <h1>{{ hero?.heading || shop.settings.site_name }}</h1>
          <p class="bz-lead">{{ hero?.subheading || shop.settings.short_description }}</p>
          <div class="bz-row">
            <Link href="/shop" class="bz-btn">{{ hero?.button_text || "কেনাকাটা শুরু করুন" }}</Link>
            <a v-if="shop.settings.phone_number" class="bz-btn ghost" :href="`tel:${shop.settings.phone_number}`">ফোনে অর্ডার</a>
          </div>
        </div>
        <div v-if="hero?.background_image" class="bz-hero-img"><img :src="url(hero.background_image)" :alt="hero.image_alt_text || ''" /></div>
      </div>
    </section>

    <section v-if="categories.length" class="bz-wrap bz-section">
      <h2>ক্যাটাগরি</h2>
      <div class="bz-cats">
        <Link v-for="c in categories" :key="c.id" :href="`/category/${c.slug}`">
          <img v-if="c.category_image" :src="url(c.category_image)" alt="" loading="lazy" @error="$event.target.remove()" />
          <span>{{ c.category_name }}</span>
        </Link>
      </div>
    </section>

    <section v-if="featured.length" class="bz-wrap bz-section">
      <div class="bz-head"><h2>বাছাই করা পণ্য</h2><Link href="/shop">সব দেখুন</Link></div>
      <div class="bz-grid"><ProductCard v-for="p in featured" :key="p.id" :product="p" /></div>
    </section>

    <section v-if="banners.length" class="bz-wrap bz-section bz-banners">
      <a v-for="b in banners" :key="b.id" :href="b.button_link || '/shop'"><img :src="url(b.banner_image)" :alt="b.alt_text || b.title || ''" loading="lazy" /></a>
    </section>

    <section v-if="latest.length" class="bz-wrap bz-section">
      <div class="bz-head"><h2>নতুন এসেছে</h2><Link href="/shop">সব দেখুন</Link></div>
      <div class="bz-grid"><ProductCard v-for="p in latest" :key="p.id" :product="p" /></div>
    </section>

    <section v-if="benefits.length" class="bz-benefits">
      <div class="bz-wrap">
        <div v-for="b in benefits" :key="b.id">
          <h3>{{ b.title }}</h3>
          <p>{{ b.description }}</p>
        </div>
      </div>
    </section>

    <section v-if="testimonials.length" class="bz-wrap bz-section">
      <h2>ক্রেতারা যা বলেন</h2>
      <div class="bz-quotes">
        <figure v-for="t in testimonials" :key="t.id">
          <div class="bz-stars" :aria-label="`${stars(t.rating)} স্টার`">{{ "★".repeat(stars(t.rating)) }}</div>
          <blockquote v-html="t.testimonial_text"></blockquote>
          <figcaption>{{ t.customer_name }}<small v-if="t.customer_location">, {{ t.customer_location }}</small></figcaption>
        </figure>
      </div>
    </section>

    <section v-if="posts.length" class="bz-wrap bz-section">
      <div class="bz-head"><h2>ব্লগ</h2><Link href="/blog">সব লেখা</Link></div>
      <div class="bz-posts"><PostCard v-for="p in posts" :key="p.slug" :post="p" /></div>
    </section>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import Shell from "./Components/Shell.vue";
import ProductCard from "./Components/ProductCard.vue";
import PostCard from "./Components/PostCard.vue";
import { url } from "./cart.js";

const props = defineProps({ shop: Object, hero: Object, banners: Array, featured: Array, latest: Array, benefits: Array, testimonials: Array, posts: Array });
const categories = computed(() => props.shop.categories.filter((c) => !c.parent_category_id).slice(0, 8));
const stars = (rating) => Math.max(1, Math.min(5, rating || 5));
</script>
