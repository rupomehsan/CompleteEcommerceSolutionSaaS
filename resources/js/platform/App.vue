<template>
  <div v-if="$route.meta.public"><router-view /></div>
  <div v-else class="pf-layout">
    <aside class="pf-side">
      <div class="pf-brand"><span class="pf-logo">P</span><div><b>Platform</b><small>SaaS অ্যাডমিন</small></div></div>
      <nav>
        <router-link to="/" exact-active-class="active">📊 ড্যাশবোর্ড</router-link>
        <router-link to="/tenants" active-class="active">🏪 শপসমূহ</router-link>
        <router-link to="/invoices" active-class="active">💳 ইনভয়েস ও পেমেন্ট</router-link>
        <router-link to="/plans" active-class="active">📦 প্ল্যান</router-link>
        <router-link to="/audit" active-class="active">🧾 অডিট লগ</router-link>
      </nav>
      <button class="pf-btn ghost pf-logout" @click="logout">লগআউট</button>
    </aside>
    <main class="pf-main"><router-view /></main>
  </div>
</template>

<script>
import api, { TOKEN_KEY } from "./api.js";

export default {
  methods: {
    async logout() {
      try { await api.post("logout"); } catch (e) { /* token may already be gone */ }
      localStorage.removeItem(TOKEN_KEY);
      this.$router.push({ name: "login" });
    },
  },
};
</script>

<style>
:root{--ink:#0f172a;--muted:#64748b;--line:#e2e8f0;--bg:#f6f7fb;--accent:#0f766e;--accent-soft:#e6fffa;--red:#b91c1c;--amber:#b45309;--green:#15803d;--blue:#1d4ed8}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:"Hind Siliguri","Noto Sans Bengali","Nirmala UI",system-ui,sans-serif;font-size:15px}
a{color:var(--accent)}
.pf-layout{display:grid;grid-template-columns:230px 1fr;min-height:100vh}
.pf-side{background:#fff;border-right:1px solid var(--line);padding:20px 14px;display:flex;flex-direction:column;gap:14px;position:sticky;top:0;height:100vh}
.pf-brand{display:flex;gap:10px;align-items:center}
.pf-brand b{display:block}.pf-brand small{color:var(--muted)}
.pf-logo{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#0f766e,#1e3a8a);color:#fff;display:grid;place-items:center;font-weight:700}
.pf-side nav{display:flex;flex-direction:column;gap:2px}
.pf-side nav a{padding:8px 10px;border-radius:8px;text-decoration:none;color:var(--muted)}
.pf-side nav a:hover{background:#f1f5f9;color:var(--ink)}
.pf-side nav a.active{background:var(--accent-soft);color:var(--accent);font-weight:600}
.pf-logout{margin-top:auto}
.pf-main{padding:26px 32px;max-width:1300px}
h1{font-size:22px;margin:0 0 16px}
.pf-card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;margin-bottom:16px}
.pf-grid{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(170px,1fr))}
.pf-stat{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px}
.pf-stat b{display:block;font-size:24px}.pf-stat span{color:var(--muted);font-size:13px}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:9px 10px;border-bottom:1px solid var(--line);vertical-align:top}
th{font-size:13px;color:var(--muted);font-weight:600;background:#f8fafc}
.pf-btn{border:1px solid var(--accent);background:var(--accent);color:#fff;border-radius:8px;padding:6px 12px;cursor:pointer;font-family:inherit;font-size:14px}
.pf-btn:disabled{opacity:.5;cursor:not-allowed}
.pf-btn.ghost{background:#fff;color:var(--accent)}
.pf-btn.danger{background:#fff;color:var(--red);border-color:#fecaca}
.pf-btn.sm{padding:3px 9px;font-size:13px}
.pf-input,select.pf-input,textarea.pf-input{border:1px solid var(--line);border-radius:8px;padding:7px 10px;font-family:inherit;font-size:14px;width:100%;background:#fff}
.pf-row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.pf-badge{display:inline-block;padding:1px 9px;border-radius:99px;font-size:12.5px;font-weight:600;background:#f1f5f9;color:#334155}
.pf-badge.active,.pf-badge.paid{background:#dcfce7;color:var(--green)}
.pf-badge.trialing{background:#dbeafe;color:var(--blue)}
.pf-badge.past_due,.pf-badge.unpaid{background:#fef3c7;color:var(--amber)}
.pf-badge.suspended,.pf-badge.cancelled,.pf-badge.void,.pf-badge.failed{background:#fee2e2;color:var(--red)}
.pf-muted{color:var(--muted);font-size:13px}
.pf-alert{padding:10px 14px;border-radius:10px;margin-bottom:12px}
.pf-alert.ok{background:#f0fdf4;border:1px solid #bbf7d0}.pf-alert.err{background:#fef2f2;border:1px solid #fecaca}
.pf-pager{display:flex;gap:8px;align-items:center;margin-top:12px}
label.pf-label{display:block;font-size:13px;color:var(--muted);margin:8px 0 4px}
@media (max-width:900px){.pf-layout{grid-template-columns:1fr}.pf-side{position:relative;height:auto}.pf-main{padding:16px}}
</style>
