<template>
  <span
    v-if="status == 'Open'"
    class="rounded-full border border-blue-400 bg-blue-500/15 px-3 py-1 text-sm text-blue-300"
    >Open</span
  >

  <span
    v-else-if="status == 'In Progress'"
    class="rounded-full border border-purple-400 bg-purple-500/15 px-3 py-1 text-sm text-purple-300"
    >In Progress</span
  >

  <span
    v-else-if="status == 'Waiting'"
    class="rounded-full border border-amber-400 bg-amber-500/15 px-3 py-1 text-sm text-amber-300"
    >Waiting</span
  >

  <span
    v-else-if="status == 'Resolved'"
    class="rounded-full border border-green-400 bg-green-500/15 px-3 py-1 text-sm text-green-300"
    >Resolved</span
  >

  <span
    v-else-if="status == 'Closed'"
    class="rounded-full border border-zinc-400 bg-zinc-500/15 px-3 py-1 text-sm text-zinc-300"
    >Closed</span
  >
</template>

<script setup>
defineProps(["status"]);
</script>
