<template>
  <div class="flex items-center gap-4">
    <div
      class="bg-card-bg border-border-muted flex h-14 w-14 items-center justify-center rounded-md border"
    >
      <Icon :name="icon" class="text-3xl" />
    </div>
    <div class="flex flex-1 flex-col gap-2">
      <h3 class="text-lg font-semibold">{{ title }}</h3>
      <p class="text-text-muted">{{ description }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps(["icon", "title", "description"]);
</script>
