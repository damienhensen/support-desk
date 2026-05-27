<script setup>
const props = defineProps({
  currentPage: { type: Number, default: 1 },
  totalPages: { type: Number, required: true },
});

const emit = defineEmits(["change"]);

const pages = computed(() => {
  const current = props.currentPage;
  const total = props.totalPages;

  if (total <= 7) {
    return Array.from({ length: total }, (_, i) => i + 1);
  }

  if (current <= 4) {
    return [1, 2, 3, 4, 5, "...", total];
  }

  if (current >= total - 3) {
    return [1, "...", total - 4, total - 3, total - 2, total - 1, total];
  }

  return [1, "...", current - 1, current, current + 1, "...", total];
});

const goToPage = (page) => {
  if (page === "...") return;
  if (page === props.currentPage) return;
  if (page < 1 || page > props.totalPages) return;

  emit("change", page);
};
</script>

<template>
  <div class="flex gap-2">
    <button
      class="border-border-muted flex h-8 w-8 cursor-pointer items-center justify-center rounded-md border text-xs disabled:cursor-not-allowed disabled:opacity-50"
      :disabled="currentPage === 1"
      @click="goToPage(currentPage - 1)"
    >
      <Icon name="heroicons:chevron-left" />
    </button>

    <button
      v-for="(page, index) in pages"
      :key="`${page}-${index}`"
      class="flex h-8 w-8 items-center justify-center rounded-md border text-xs"
      :class="
        page === currentPage
          ? 'border-primary bg-primary/25 cursor-pointer'
          : page === '...'
            ? 'border-border-muted cursor-default'
            : 'border-border-muted cursor-pointer'
      "
      :disabled="page === '...'"
      @click="goToPage(page)"
    >
      <span>{{ page }}</span>
    </button>

    <button
      class="border-border-muted flex h-8 w-8 cursor-pointer items-center justify-center rounded-md border text-xs disabled:cursor-not-allowed disabled:opacity-50"
      :disabled="currentPage === totalPages"
      @click="goToPage(currentPage + 1)"
    >
      <Icon name="heroicons:chevron-right" />
    </button>
  </div>
</template>
