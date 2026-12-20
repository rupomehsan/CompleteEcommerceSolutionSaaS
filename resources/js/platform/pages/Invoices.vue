<template>
  <div>
    <h1>ইনভয়েস ও পেমেন্ট</h1>
    <div v-if="msg" class="pf-alert" :class="msgOk ? 'ok' : 'err'">{{ msg }}</div>
    <div class="pf-card">
      <div class="pf-row" style="margin-bottom:12px">
        <label><input v-model="needsReview" type="checkbox" @change="load(1)" /> শুধু যাচাই বাকি</label>
        <select v-model="status" class="pf-input" style="max-width:170px" @change="load(1)">
          <option value="">সব অবস্থা</option><option value="unpaid">অপরিশোধিত</option><option value="paid">পরিশোধিত</option><option value="void">বাতিল</option>
        </select>
        <input v-model="search" class="pf-input" style="max-width:240px" placeholder="ইনভয়েস / TrxID…" @keyup.enter="load(1)" />
        <button class="pf-btn ghost" @click="load(1)">খুঁজুন</button>
      </div>
      <table>
        <thead><tr><th>ইনভয়েস</th><th>শপ</th><th>প্ল্যান</th><th>টাকা</th><th>অবস্থা</th><th>মার্চেন্টের দেওয়া তথ্য</th><th></th></tr></thead>
        <tbody>
          <tr v-for="i in rows" :key="i.id">
            <td><b>{{ i.invoice_number }}</b><div class="pf-muted">শেষ: {{ date(i.due_date) }}</div></td>
            <td><router-link v-if="i.tenant" :to="`/tenants/${i.tenant.id}`">{{ i.tenant.name }}</router-link></td>
            <td>{{ i.plan?.name }} <span class="pf-muted">{{ i.billing_cycle === "yearly" ? "বাৎসরিক" : "মাসিক" }}</span></td>
            <td>{{ taka(i.amount) }}</td>
            <td><span class="pf-badge" :class="i.status">{{ STATUS_LABELS[i.status] }}</span></td>
            <td>
              <div v-if="i.payment_submission">
                <b>{{ i.payment_submission.method }}</b> · {{ i.payment_submission.transaction_id }}
                <div class="pf-muted">{{ i.payment_submission.sender_number }} · {{ date(i.submitted_at) }}</div>
              </div>
              <span v-else-if="i.status === 'paid'" class="pf-muted">{{ i.gateway }} · {{ i.transaction_id }}</span>
              <span v-else class="pf-muted">—</span>
            </td>
            <td style="white-space:nowrap">
              <template v-if="i.status === 'unpaid'">
                <button class="pf-btn sm" @click="markPaid(i)">পরিশোধিত</button>
                <button class="pf-btn sm danger" @click="voidInvoice(i)">বাতিল</button>
              </template>
            </td>
          </tr>
          <tr v-if="!rows.length"><td colspan="7" class="pf-muted">কিছু নেই</td></tr>
        </tbody>
      </table>
      <div class="pf-pager" v-if="meta.last_page > 1">
        <button class="pf-btn sm ghost" :disabled="meta.current_page <= 1" @click="load(meta.current_page - 1)">আগে</button>
        <span class="pf-muted">{{ meta.current_page }} / {{ meta.last_page }}</span>
        <button class="pf-btn sm ghost" :disabled="meta.current_page >= meta.last_page" @click="load(meta.current_page + 1)">পরে</button>
      </div>
    </div>
  </div>
</template>

<script>
import api, { date, taka, errorMessage, STATUS_LABELS } from "../api.js";

export default {
  data() {
    return { rows: [], meta: {}, status: "", search: "", needsReview: this.$route.query.needs_review === "1", msg: "", msgOk: true, STATUS_LABELS };
  },
  mounted() {
    this.load(1);
  },
  methods: {
    date, taka,
    async load(page) {
      const params = { page, status: this.status || undefined, search: this.search || undefined, needs_review: this.needsReview ? 1 : undefined };
      const { data } = await api.get("invoices", { params });
      this.rows = data.data.data;
      this.meta = data.data;
    },
    async markPaid(i) {
      const trx = window.prompt("Transaction ID (bKash/Nagad স্টেটমেন্টের সাথে মিলিয়ে নিন):", i.payment_submission?.transaction_id || "");
      if (trx === null) return;
      try {
        const { data } = await api.post(`invoices/${i.id}/mark-paid`, { transaction_id: trx || undefined });
        this.msg = data.message; this.msgOk = true;
        await this.load(this.meta.current_page || 1);
      } catch (e) {
        this.msg = errorMessage(e); this.msgOk = false;
      }
    },
    async voidInvoice(i) {
      const reason = window.prompt("বাতিলের কারণ:");
      if (reason === null) return;
      try {
        const { data } = await api.post(`invoices/${i.id}/void`, { reason });
        this.msg = data.message; this.msgOk = true;
        await this.load(this.meta.current_page || 1);
      } catch (e) {
        this.msg = errorMessage(e); this.msgOk = false;
      }
    },
  },
};
</script>
