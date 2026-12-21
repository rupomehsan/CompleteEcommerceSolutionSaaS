<template>
  <Head :title="title ? `${title} | ${name}` : s.meta_title || name">
    <meta v-if="description || s.meta_description" head-key="description" name="description" :content="description || s.meta_description" />
  </Head>

  <div class="theme-business">
    <a class="bz-skip" href="#main">মূল অংশে যান</a>

    <header class="bz-header">
      <div class="bz-wrap bz-bar">
        <button type="button" class="bz-icon bz-only-mobile" :aria-expanded="menu" aria-controls="bz-nav" aria-label="মেনু" @click="menu = !menu">
          <i :class="menu ? 'fa-solid fa-xmark' : 'fa-solid fa-bars'" aria-hidden="true"></i>
        </button>

        <Link href="/" class="bz-brand">
          <img v-if="logo" :src="logo" :alt="name" @error="logoFailed = true" />
          <span v-else>{{ name }}</span>
        </Link>

        <form class="bz-search" role="search" @submit.prevent="search">
          <input v-model="q" type="search" placeholder="পণ্য খুঁজুন" aria-label="পণ্য খুঁজুন" />
          <button type="submit" aria-label="খুঁজুন"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
        </form>

        <a v-if="s.phone_number" class="bz-phone" :href="`tel:${s.phone_number}`"><i class="fa-solid fa-phone" aria-hidden="true"></i> {{ s.phone_number }}</a>

        <Link href="/cart" class="bz-icon" :aria-label="`কার্ট, ${count}টি পণ্য`">
          <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
          <span v-if="count" class="bz-count">{{ count }}</span>
        </Link>
      </div>

      <nav id="bz-nav" class="bz-nav" :class="{ open: menu }" aria-label="প্রধান মেনু">
        <ul class="bz-wrap">
          <li><Link href="/shop">সব পণ্য</Link></li>
          <li v-for="c in top" :key="c.id">
            <Link :href="`/category/${c.slug}`">{{ c.category_name }}</Link>
            <ul v-if="children(c.id).length">
              <li v-for="child in children(c.id)" :key="child.id"><Link :href="`/category/${child.slug}`">{{ child.category_name }}</Link></li>
            </ul>
          </li>
          <li v-if="shop.has_blog"><Link href="/blog">ব্লগ</Link></li>
        </ul>
      </nav>
    </header>

    <div id="main" class="bz-main"><slot /></div>

    <footer class="bz-footer">
      <div class="bz-wrap bz-foot-grid">
        <div>
          <h2>{{ name }}</h2>
          <p v-if="s.short_description">{{ s.short_description }}</p>
          <p v-if="socials.length" class="bz-social">
            <a v-for="link in socials" :key="link.icon" :href="link.url" target="_blank" rel="noopener" :aria-label="link.name"><i :class="link.icon" aria-hidden="true"></i></a>
          </p>
        </div>
        <div>
          <h3>কেনাকাটা</h3>
          <ul>
            <li><Link href="/shop">সব পণ্য</Link></li>
            <li v-for="c in top.slice(0, 5)" :key="c.id"><Link :href="`/category/${c.slug}`">{{ c.category_name }}</Link></li>
          </ul>
        </div>
        <div>
          <h3>যোগাযোগ</h3>
          <ul>
            <li v-if="s.phone_number"><a :href="`tel:${s.phone_number}`">{{ s.phone_number }}</a></li>
            <li v-if="s.email"><a :href="`mailto:${s.email}`">{{ s.email }}</a></li>
            <li v-if="s.address">{{ s.address }}</li>
            <li v-if="s.business_hours">{{ s.business_hours }}</li>
          </ul>
        </div>
      </div>
      <div class="bz-wrap bz-copy">
        <span>© {{ new Date().getFullYear() }} {{ name }}</span>
        <a v-if="saas.show_branding" :href="saas.signup_url" target="_blank" rel="noopener">আপনিও নিজের শপ খুলুন</a>
      </div>
    </footer>

    <div class="bz-toast" :class="{ on: cart.state.message }" role="status" aria-live="polite">{{ cart.state.message }}</div>
  </div>
</template>

<script setup>
import "../theme.css";
import { computed, ref } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import { cart, url } from "../cart.js";

defineProps({
  title: { type: String, default: "" },
  description: { type: String, default: "" },
});

const page = usePage();
const shop = computed(() => page.props.shop);
const s = computed(() => shop.value.settings || {});
const saas = computed(() => page.props.saas || {});
const name = computed(() => s.value.site_name || "Shop");
const count = cart.count;

const logoFailed = ref(false);
const logo = computed(() => (logoFailed.value ? null : url(s.value.image)));

const menu = ref(false);
const q = ref(page.props.filters?.q || "");
const search = () => router.get("/shop", q.value.trim() ? { q: q.value.trim() } : {});

const top = computed(() => shop.value.categories.filter((c) => !c.parent_category_id));
const children = (id) => shop.value.categories.filter((c) => c.parent_category_id === id);

const socials = computed(() =>
  [
    { name: "Facebook", icon: "fa-brands fa-facebook-f", url: s.value.facebook },
    { name: "Instagram", icon: "fa-brands fa-instagram", url: s.value.instagram },
    { name: "YouTube", icon: "fa-brands fa-youtube", url: s.value.youtube },
    { name: "Messenger", icon: "fa-brands fa-facebook-messenger", url: s.value.messenger_url },
  ].filter((link) => /^https?:\/\//.test(link.url || ""))
);
</script>
