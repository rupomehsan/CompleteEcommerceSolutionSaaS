<template>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Type</th><th>Name</th><th>Value</th><th>When</th></tr></thead>
      <tbody>
        <tr v-for="record in records" :key="record.type">
          <td><b>{{ record.type }}</b></td>
          <td><code>{{ record.name }}</code></td>
          <td><code>{{ record.value }}</code></td>
          <td class="cell-muted">{{ WHEN[record.type] }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  props: { records: { type: Array, required: true } },
  data: () => ({ WHEN: { A: "For the main domain (shop.com)", CNAME: "For a sub-domain (www.shop.com)", TXT: "Always, proves ownership" } }),
};
</script>
