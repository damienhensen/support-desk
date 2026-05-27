<template>
  <span
    v-if="priority == 'Low'"
    class="rounded-full border border-green-400 bg-green-600/25 px-3 py-1 text-sm text-green-400"
    >Low</span
  >
  <span
    v-else-if="priority == 'Medium'"
    class="rounded-full border border-orange-400 bg-orange-600/25 px-3 py-1 text-sm text-orange-400"
    >Medium</span
  >
  <span
    v-else-if="priority == 'High'"
    class="border-error text-error bg-error/25 rounded-full border px-3 py-1 text-sm"
    >High</span
  >
  <span
    v-else-if="priority == 'Urgent'"
    class="rounded-full border border-red-400 bg-red-600/25 px-3 py-1 text-sm text-red-400"
    >Urgent</span
  >
</template>

<script setup>
defineProps(["priority"]);
</script>
