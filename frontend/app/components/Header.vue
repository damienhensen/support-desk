<template>
  <header
    class="border-border-divider bg-app-bg relative flex items-center justify-end gap-8 border-b px-8 py-4"
  >
    <div
      :class="[
        { 'w-full': focused },
        'relative w-[25%] transition-all duration-500',
      ]"
    >
      <Icon
        name="heroicons:magnifying-glass"
        class="text-text-muted absolute top-1/2 left-4 -translate-y-1/2 text-2xl"
      />

      <input
        v-model="query"
        @focus="focused = true"
        @blur="focused = false"
        :class="[
          'border-border-muted w-full rounded-lg border py-2 pr-4 pl-12 outline-none',
        ]"
        type="text"
        placeholder="Search tickets, users, etc."
      />
    </div>

    <Icon name="heroicons:bell" class="text-3xl" />
  </header>
</template>

<script setup>
const query = ref("");
const focused = ref(false);
</script>
