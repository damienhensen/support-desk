<template>
  <div class="flex items-center gap-4">
    <div
      :class="[
        iconBG,
        'bg-primary flex h-10 w-10 items-center justify-center rounded-full text-lg font-semibold',
      ]"
    >
      <span>{{ step }}</span>
    </div>
    <p class="text-text-muted flex-1">{{ description }}</p>
  </div>
</template>

<script setup>
defineProps(["step", "description"]);
</script>
