<template>
  <Shell :title="$t('নতুন পাসওয়ার্ড')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('নতুন পাসওয়ার্ড') }]" />
    <div class="bz-wrap bz-section">
      <div class="bz-authbox">
        <template v-if="valid">
          <h1>{{ $t("নতুন পাসওয়ার্ড দিন") }}</h1>
          <form @submit.prevent="submit">
            <label class="bz-field">{{ $t("নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)") }}
              <input v-model="form.password" class="bz-input" type="password" required minlength="6" autocomplete="new-password" />
            </label>
            <p v-if="form.errors.password" class="bz-error" role="alert">{{ form.errors.password }}</p>
            <button class="bz-btn lg block" :disabled="form.processing">{{ $t("পাসওয়ার্ড বদলান") }}</button>
          </form>
        </template>
        <template v-else>
          <h1>{{ $t("লিংকটি কাজ করছে না") }}</h1>
          <p class="sub">{{ $t("এই লিংকের মেয়াদ শেষ হয়েছে বা আগেই ব্যবহার করা হয়েছে।") }}</p>
          <Link href="/account/forgot" class="bz-btn block">{{ $t("আবার রিসেটের অনুরোধ করুন") }}</Link>
        </template>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { useForm } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";

defineProps({ shop: Object, valid: Boolean });
const form = useForm({ password: "" });
// the signed link (with its query string) is the address the new password is sent to
const submit = () => form.post(window.location.pathname + window.location.search);
</script>
