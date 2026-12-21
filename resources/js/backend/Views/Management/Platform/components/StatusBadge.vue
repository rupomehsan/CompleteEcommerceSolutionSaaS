<template>
  <span class="status-badge" :class="TONES[status]">{{ LABELS[status] || status }}</span>
</template>

<script>
const LABELS = {
  pending: "Setting up", trialing: "Trial", active: "Active", past_due: "Payment due", suspended: "Suspended", cancelled: "Cancelled",
  unpaid: "Unpaid", paid: "Paid", void: "Void", failed: "Failed", inactive: "Hidden",
};
const TONES = {
  trialing: "is-info", active: "is-success", past_due: "is-warning", suspended: "is-danger", cancelled: "is-danger",
  pending: "is-info", unpaid: "is-warning", paid: "is-success", void: "", failed: "is-danger", inactive: "is-warning",
};

export default {
  props: { status: { type: String, default: "" } },
  data: () => ({ LABELS, TONES }),
};
</script>
