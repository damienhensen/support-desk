<template>
  <nuxt-link
    :to="link"
    class="hover:bg-primary-hover flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium"
  >
    <Icon :name="icon" class="text-2xl" />
    <span>{{ text }}</span>
  </nuxt-link>
</template>

<script setup>
defineProps(["link", "icon", "text"]);
</script>

<style scoped>
.router-link-active {
  background-color: var(--color-primary-active);
}
</style>
