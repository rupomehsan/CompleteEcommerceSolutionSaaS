<template>
  <div style="min-height:100vh;display:grid;place-items:center;padding:20px">
    <form class="pf-card" style="width:100%;max-width:380px" @submit.prevent="submit">
      <h1>প্ল্যাটফর্ম অ্যাডমিন লগইন</h1>
      <div v-if="error" class="pf-alert err">{{ error }}</div>
      <label class="pf-label">ইমেইল</label>
      <input v-model="email" class="pf-input" type="email" required autocomplete="username" />
      <label class="pf-label">পাসওয়ার্ড</label>
      <input v-model="password" class="pf-input" type="password" required autocomplete="current-password" />
      <button class="pf-btn" style="width:100%;margin-top:14px" :disabled="loading">{{ loading ? "অপেক্ষা করুন…" : "লগইন" }}</button>
    </form>
  </div>
</template>

<script>
import api, { TOKEN_KEY, errorMessage } from "../api.js";

export default {
  data: () => ({ email: "", password: "", error: "", loading: false }),
  methods: {
    async submit() {
      this.loading = true;
      this.error = "";
      try {
        const { data } = await api.post("login", { email: this.email, password: this.password });
        localStorage.setItem(TOKEN_KEY, data.data.access_token);
        this.$router.push({ name: "dashboard" });
      } catch (e) {
        this.error = errorMessage(e);
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>
