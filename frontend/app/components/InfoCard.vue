<template>
  <div class="border-border-muted flex gap-3 rounded-md border p-6">
    <Icon name="heroicons:information-circle" class="text-primary text-4xl" />

    <div class="flex flex-1 flex-col gap-2 pt-1">
      <h3 class="text-lg font-semibold">{{ title }}</h3>
      <p class="text-text-muted">{{ description }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps(["title", "description"]);
</script>
