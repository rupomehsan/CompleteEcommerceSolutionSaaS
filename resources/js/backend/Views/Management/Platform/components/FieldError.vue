<template>
  <small v-if="errors?.length" class="text-danger d-block" role="alert">{{ errors[0] }}</small>
</template>

<script>
export default { props: { errors: { type: Array, default: null } } };
</script>
