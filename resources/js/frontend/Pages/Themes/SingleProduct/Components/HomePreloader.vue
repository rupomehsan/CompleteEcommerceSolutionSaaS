<template>
  <div class="hp-wrap">
    <!-- Header skeleton -->
    <header class="hp-header">
      <div class="hp-logo">
        <div class="hp-shimmer hp-logo-circle"></div>
        <div class="hp-shimmer hp-logo-text"></div>
      </div>
    </header>

    <!-- Hero skeleton -->
    <section class="hp-hero container">
      <div class="hp-shimmer hp-hero-block">
        <div class="hp-hero-lines">
          <div class="hp-shimmer hp-line hp-line-lg"></div>
          <div class="hp-shimmer hp-line hp-line-md"></div>
          <div class="hp-shimmer hp-line hp-line-sm"></div>
        </div>
      </div>
    </section>

    <!-- Product gallery skeleton -->
    <section class="hp-gallery container">
      <div class="hp-shimmer hp-gallery-tag"></div>
      <div class="hp-shimmer hp-gallery-frame"></div>
      <div class="hp-gallery-dots">
        <span class="hp-shimmer hp-dot" v-for="i in 5" :key="i"></span>
      </div>
    </section>
  </div>
</template>

<script setup></script>

<style scoped>
.hp-wrap {
  width: 100%;
}

.hp-shimmer {
  position: relative;
  overflow: hidden;
  background: #eee1d2;
  border-radius: 10px;
}
.hp-shimmer::after {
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
  animation: hp-shimmer-move 1.4s ease-in-out infinite;
}
@keyframes hp-shimmer-move {
  100% {
    transform: translateX(100%);
  }
}

/* ── Header ── */
.hp-header {
  height: 68px;
  display: flex;
  align-items: center;
  padding: 0 24px;
  max-width: 1200px;
  margin: 0 auto;
}
.hp-logo {
  display: flex;
  align-items: center;
  gap: 10px;
}
.hp-logo-circle {
  width: 38px;
  height: 38px;
  border-radius: 50%;
}
.hp-logo-text {
  width: 140px;
  height: 20px;
  border-radius: 6px;
}

/* ── Hero ── */
.hp-hero {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 0 24px;
}
.hp-hero-block {
  height: 46vh;
  min-height: 220px;
  max-height: 420px;
  border-radius: var(--radius, 16px);
  display: flex;
  align-items: flex-end;
  padding: 24px;
}
.hp-hero-lines {
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.hp-line {
  height: 16px;
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.55);
}
.hp-line-lg { width: 60%; height: 24px; }
.hp-line-md { width: 42%; }
.hp-line-sm { width: 30%; }

/* ── Gallery ── */
.hp-gallery {
  max-width: 1200px;
  width: 100%;
  margin: 28px auto 0;
  padding: 0 24px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
}
.hp-gallery-tag {
  width: 180px;
  height: 18px;
  align-self: flex-start;
}
.hp-gallery-frame {
  width: 100%;
  height: 320px;
  border-radius: var(--radius, 16px);
}
.hp-gallery-dots {
  display: flex;
  gap: 8px;
}
.hp-dot {
  width: 9px;
  height: 9px;
  border-radius: 50%;
}

@media (max-width: 600px) {
  .hp-hero-block { height: 38vh; min-height: 180px; }
  .hp-gallery-frame { height: 260px; }
}
</style>
