<template>
  <div class="py-3" style="max-width:900px">
    <h4 class="mb-1">কাস্টম ডোমেইন</h4>
    <p class="text-muted">নিজের ডোমেইন (যেমন <b>rupomwatch.com</b>) দিয়ে শপ চালান। এই ফিচার সব প্ল্যানে (Basic, Medium ও Professional) পাওয়া যায়।</p>

    <div v-if="blocked" class="alert alert-warning">
      আপনার প্ল্যানে কাস্টম ডোমেইন নেই। <router-link :to="{ name: 'SaasBilling' }">আপগ্রেড করুন</router-link>
    </div>

    <template v-else>
      <form class="card mb-3" @submit.prevent="add"><div class="card-body d-flex gap-2">
        <input v-model="newDomain" class="form-control" placeholder="rupomwatch.com বা www.rupomwatch.com" required />
        <button class="btn btn-primary text-nowrap">ডোমেইন যোগ করুন</button>
      </div></form>

      <div v-for="d in domains" :key="d.id" class="card mb-3"><div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <b>{{ d.domain }}</b>
            <span v-if="d.is_primary" class="badge bg-primary ms-1">প্রধান</span>
            <span v-if="d.verified" class="badge bg-success ms-1">যাচাই হয়েছে</span>
            <span v-else class="badge bg-warning ms-1">যাচাই বাকি</span>
            <span v-if="d.platform" class="badge bg-secondary ms-1">প্ল্যাটফর্ম সাবডোমেইন</span>
          </div>
          <div class="d-flex gap-2">
            <button v-if="!d.verified" class="btn btn-sm btn-outline-primary" @click="verify(d)">যাচাই করুন</button>
            <button v-if="d.verified && !d.is_primary" class="btn btn-sm btn-outline-primary" @click="primary(d)">প্রধান করুন</button>
            <button v-if="!d.platform" class="btn btn-sm btn-outline-danger" @click="remove(d)">মুছুন</button>
          </div>
        </div>

        <div v-if="d.dns && !d.verified" class="mt-3">
          <p class="small mb-2">আপনার ডোমেইন প্রোভাইডারের DNS সেটিংসে এই রেকর্ডগুলো যোগ করুন:</p>
          <table class="table table-sm small mb-0">
            <thead><tr><th>Type</th><th>Name / Host</th><th>Value</th><th></th></tr></thead>
            <tbody>
              <tr v-for="(r, i) in d.dns" :key="i">
                <td><b>{{ r.type }}</b></td>
                <td><code>{{ r.name }}</code></td>
                <td><code>{{ r.value }}</code></td>
                <td class="text-muted">{{ r.note || "আবশ্যক" }}</td>
              </tr>
            </tbody>
          </table>
          <p class="small text-muted mt-2 mb-0">CNAME বা A-এর মধ্যে একটি দিন, আর TXT রেকর্ড অবশ্যই দিতে হবে। যাচাই প্রতি ১০ মিনিটে নিজে থেকেও চেষ্টা হয়।</p>
        </div>
      </div></div>
    </template>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data: () => ({ domains: [], newDomain: "", blocked: false }),
  mounted() {
    this.load();
  },
  methods: {
    async load() {
      try {
        this.domains = (await axios.get("saas/domains")).data.data.domains;
      } catch (e) {
        if (e.response?.data?.code === "plan_feature") this.blocked = true;
      }
    },
    async add() {
      const { data } = await axios.post("saas/domains", { domain: this.newDomain });
      window.s_alert?.(data.message);
      this.newDomain = "";
      await this.load();
    },
    async verify(d) {
      try {
        const { data } = await axios.post(`saas/domains/${d.id}/verify`);
        window.s_alert?.(data.message);
      } finally {
        await this.load();
      }
    },
    async primary(d) {
      await axios.post(`saas/domains/${d.id}/primary`);
      await this.load();
    },
    async remove(d) {
      if (!(await window.s_confirm(`${d.domain} মুছে ফেলবেন?`))) return;
      await axios.delete(`saas/domains/${d.id}`);
      await this.load();
    },
  },
};
</script>
