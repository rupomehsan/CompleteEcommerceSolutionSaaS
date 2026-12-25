<template>
  <Shell :title="$t('অ্যাকাউন্ট খুলুন')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('অ্যাকাউন্ট খুলুন') }]" />
    <div class="bz-wrap bz-section">
      <div class="bz-authbox">
        <h1>{{ $t("নতুন অ্যাকাউন্ট খুলুন") }}</h1>
        <p class="sub">{{ $t("এক মিনিটেই হয়ে যাবে। অর্ডারের অবস্থা নিজেই দেখতে পারবেন।") }}</p>
        <form @submit.prevent="submit">
          <label class="bz-field">{{ $t("নাম") }}
            <input v-model.trim="form.name" class="bz-input" name="name" required maxlength="120" autocomplete="name" :placeholder="$t('আপনার পুরো নাম')" />
            <small v-if="form.errors.name" class="bz-error">{{ form.errors.name }}</small>
          </label>
          <label class="bz-field">{{ $t("মোবাইল নম্বর") }}
            <input v-model.trim="form.phone" class="bz-input" name="phone" required type="tel" inputmode="tel" autocomplete="tel" placeholder="01XXXXXXXXX" />
            <small v-if="form.errors.phone" class="bz-error">{{ form.errors.phone }}</small>
          </label>
          <label class="bz-field">{{ $t("ইমেইল (না দিলেও চলবে)") }}
            <input v-model.trim="form.email" class="bz-input" name="email" type="email" autocomplete="email" />
            <small v-if="form.errors.email" class="bz-error">{{ form.errors.email }}</small>
          </label>
          <label class="bz-field">{{ $t("পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)") }}
            <input v-model="form.password" class="bz-input" name="password" type="password" required minlength="6" autocomplete="new-password" />
            <small v-if="form.errors.password" class="bz-error">{{ form.errors.password }}</small>
          </label>
          <button class="bz-btn lg block" :disabled="form.processing">{{ form.processing ? $t("অপেক্ষা করুন…") : $t("অ্যাকাউন্ট খুলুন") }}</button>
        </form>
        <p class="alt">{{ $t("আগে থেকেই অ্যাকাউন্ট আছে?") }} <Link :href="`/account/login${nextQuery}`">{{ $t("লগইন করুন") }}</Link></p>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";

const props = defineProps({ shop: Object, next: { type: String, default: "/account" } });
const form = useForm({ name: "", phone: "", email: "", password: "", next: props.next });
const nextQuery = computed(() => (props.next && props.next !== "/account" ? `?next=${encodeURIComponent(props.next)}` : ""));
const submit = () => form.post("/account/register", { onFinish: () => form.reset("password") });
</script>
