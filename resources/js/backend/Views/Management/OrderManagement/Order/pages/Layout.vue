<template>
    <!-- keyed: going from create to edit must open a fresh form -->
    <router-view :key="$route.name"></router-view>
</template>

<script>

export default {

}
</script>

<style></style>
