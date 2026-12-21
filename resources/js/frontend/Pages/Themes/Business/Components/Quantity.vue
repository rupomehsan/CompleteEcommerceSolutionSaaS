<template>
  <div class="bz-qty">
    <button type="button" aria-label="কমান" :disabled="modelValue <= 1" @click="$emit('update:modelValue', modelValue - 1)">−</button>
    <input :value="modelValue" type="number" min="1" max="1000" aria-label="পরিমাণ" @change="$emit('update:modelValue', Math.max(1, Math.min(1000, Number($event.target.value) || 1)))" />
    <button type="button" aria-label="বাড়ান" @click="$emit('update:modelValue', modelValue + 1)">+</button>
  </div>
</template>

<script setup>
defineProps({ modelValue: { type: Number, required: true } });
defineEmits(["update:modelValue"]);
</script>
