<template>
  <footer class="site-footer">

    <!-- Top wave divider -->
    <div class="footer-wave">
      <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,30 C240,60 480,0 720,30 C960,60 1200,0 1440,30 L1440,60 L0,60 Z" style="fill: var(--dark)"/>
      </svg>
    </div>

    <div class="footer-body">
      <div class="container">
        <div class="footer-grid">

          <!-- Brand column -->
          <div class="fg-brand">
            <div class="fg-logo-wrap">
              <img v-if="siteData.logoUrl" :src="siteData.logoUrl" class="fg-logo-img" :alt="siteData.name" />
              <span v-else class="fg-logo-emoji" aria-hidden="true">{{ (siteData.name || 'S').charAt(0) }}</span>
              <span class="fg-brand-name">{{ siteData.name }}<span class="fg-dot">.</span></span>
            </div>
            <p v-if="siteData.shortDescription" class="fg-tagline">{{ siteData.shortDescription }}</p>

            <!-- Social icons -->
            <div v-if="hasSocial" class="fg-social">
              <a v-if="siteData.facebook"  :href="siteData.facebook"  target="_blank" rel="noopener" class="fsoc-link fsoc-fb"  aria-label="Facebook">
                <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
              </a>
              <a v-if="siteData.instagram" :href="siteData.instagram" target="_blank" rel="noopener" class="fsoc-link fsoc-ig"  aria-label="Instagram">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
              </a>
              <a v-if="siteData.twitter"   :href="siteData.twitter"   target="_blank" rel="noopener" class="fsoc-link fsoc-tw"  aria-label="Twitter / X">
                <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
              </a>
              <a v-if="siteData.linkedin"  :href="siteData.linkedin"  target="_blank" rel="noopener" class="fsoc-link fsoc-li"  aria-label="LinkedIn">
                <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
              </a>
              <a v-if="siteData.youtube"   :href="siteData.youtube"   target="_blank" rel="noopener" class="fsoc-link fsoc-yt"  aria-label="YouTube">
                <svg viewBox="0 0 24 24" fill="none" width="16" height="16"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 001.46 6.42 29 29 0 001 12a29 29 0 00.46 5.58 2.78 2.78 0 001.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.96A29 29 0 0023 12a29 29 0 00-.46-5.58z" fill="rgba(255,255,255,0.18)"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#fff"/></svg>
              </a>
            </div>
          </div>

          <!-- Contact column -->
          <div class="fg-col">
            <h4 class="fg-col-title">
              <i class="fg-col-icon fa-solid fa-headset" aria-hidden="true"></i> যোগাযোগ
            </h4>
            <ul class="fg-list">
              <li v-if="siteData.phone">
                <i class="fg-list-icon fa-solid fa-phone" aria-hidden="true"></i>
                <a :href="`tel:${siteData.phone}`" class="fg-link">{{ siteData.phone }}</a>
              </li>
              <li v-if="siteData.address">
                <i class="fg-list-icon fa-solid fa-location-dot" aria-hidden="true"></i>
                <span>{{ siteData.address }}</span>
              </li>
              <li v-if="siteData.hours">
                <i class="fg-list-icon fa-regular fa-clock" aria-hidden="true"></i>
                <span>{{ siteData.hours }}</span>
              </li>
            </ul>
          </div>

          <!-- Order column -->
          <div class="fg-col">
            <h4 class="fg-col-title">
              <i class="fg-col-icon fa-solid fa-bag-shopping" aria-hidden="true"></i> অর্ডার করুন
            </h4>
            <ul class="fg-list">
              <li><i class="fg-list-icon fa-solid fa-circle-check" aria-hidden="true"></i><span>অনলাইনে অর্ডার করুন</span></li>
              <li><i class="fg-list-icon fa-solid fa-truck-fast" aria-hidden="true"></i><span>দ্রুত হোম ডেলিভারি</span></li>
              <li><i class="fg-list-icon fa-solid fa-hand-holding-dollar" aria-hidden="true"></i><span>ক্যাশ অন ডেলিভারি</span></li>
              <li><i class="fg-list-icon fa-solid fa-gift" aria-hidden="true"></i><span>বিশেষ অফার ও ছাড়</span></li>
            </ul>
          </div>

        </div>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
      <div class="container">
        <div class="footer-bottom-inner">
          <p class="footer-copy">
            &copy; {{ new Date().getFullYear() }} <strong>{{ siteData.name }}</strong> · সর্বস্বত্ব সংরক্ষিত
          </p>
          <p v-if="saas.show_branding" class="footer-dev">
            Powered by <a :href="saas.signup_url" target="_blank" rel="noopener" class="footer-dev-link">{{ appName }}</a>, আপনিও নিজের শপ খুলুন
          </p>
          <p class="footer-dev">
            Developed by <a href="https://priyosoftware.com" target="_blank" rel="noopener" class="footer-dev-link">priyosoftware.com</a>
          </p>
        </div>
      </div>
    </div>

  </footer>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';
import { usePage } from '@inertiajs/vue3';

// SaaS: shown on plans without "remove_branding"
const saas = computed(() => usePage().props.saas || {});
const appName = import.meta.env.VITE_APP_NAME || 'our platform';

const { siteData } = storeToRefs(useHomePageStore());

const hasSocial = computed(() =>
  siteData.value.facebook || siteData.value.instagram ||
  siteData.value.twitter  || siteData.value.linkedin  ||
  siteData.value.youtube
);
</script>
