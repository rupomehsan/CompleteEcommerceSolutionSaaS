<template>
  <section class="sk-section">
    <div class="container">
      <div class="sk-shimmer sk-card" :style="{ height }">
        <div class="sk-shimmer sk-line sk-line-title"></div>
        <div class="sk-shimmer sk-line" v-for="i in lines" :key="i"></div>
      </div>
    </div>
  </section>
</template>

<script setup>
defineProps({
  height: { type: String, default: "170px" },
  lines: { type: Number, default: 2 },
});
</script>

<style scoped>
.sk-section {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 20px 24px;
}

.sk-shimmer {
  position: relative;
  overflow: hidden;
  background: #eee1d2;
  border-radius: 10px;
}
.sk-shimmer::after {
  content: "";
  position: absolute;
  inset: 0;
  transform: translateX(-100%);
  background: linear-gradient(
    90deg,
    rgba(255, 255, 255, 0) 0%,
    rgba(255, 255, 255, 0.55) 50%,
    rgba(255, 255, 255, 0) 100%
  );
  animation: sk-shimmer-move 1.4s ease-in-out infinite;
}
@keyframes sk-shimmer-move {
  100% {
    transform: translateX(100%);
  }
}

.sk-card {
  width: 100%;
  border-radius: var(--radius, 16px);
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.sk-line {
  height: 14px;
  width: 70%;
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.5);
}
.sk-line-title {
  height: 18px;
  width: 40%;
}
</style>
