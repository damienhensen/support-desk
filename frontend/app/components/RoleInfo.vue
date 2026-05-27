<template>
  <div class="flex items-center gap-4">
    <div
      :class="[
        iconBG,
        'flex h-12 w-12 items-center justify-center rounded-full',
      ]"
    >
      <Icon :name="icon" class="text-2xl" />
    </div>
    <div class="flex flex-1 flex-col gap-2">
      <h3 class="text-lg font-semibold">{{ title }}</h3>
      <p class="text-text-muted">{{ description }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps(["icon", "iconBG", "title", "description"]);
</script>
