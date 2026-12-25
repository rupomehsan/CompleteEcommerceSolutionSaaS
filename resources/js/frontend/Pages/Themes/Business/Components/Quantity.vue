<template>
  <div class="bz-qty" :class="{ sm: small }">
    <button type="button" :aria-label="$t('কমান')" :disabled="modelValue <= 1" @click="set(modelValue - 1)">−</button>
    <input :value="modelValue" type="number" min="1" max="1000" inputmode="numeric" :aria-label="$t('পরিমাণ')" @change="onInput" />
    <button type="button" :aria-label="$t('বাড়ান')" :disabled="modelValue >= 1000" @click="set(modelValue + 1)">+</button>
  </div>
</template>

<script setup>
const props = defineProps({ modelValue: { type: Number, required: true }, small: Boolean });
const emit = defineEmits(["update:modelValue"]);

const clamp = (n) => Math.max(1, Math.min(1000, Number(n) || 1));
const set = (n) => emit("update:modelValue", clamp(n));

function onInput(event) {
  const value = clamp(event.target.value);
  event.target.value = value; // shows the corrected number even when the model did not change
  if (value !== props.modelValue) emit("update:modelValue", value);
}
</script>
