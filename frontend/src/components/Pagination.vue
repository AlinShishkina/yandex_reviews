<template>
  <div class="pagination" v-if="lastPage > 1">
    <button
      v-for="page in pages"
      :key="page"
      :disabled="page === currentPage"
      @click="$emit('page-changed', page)"
      :class="{ active: page === currentPage }"
    >
      {{ page }}
    </button>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  currentPage: Number,
  lastPage: Number
});

const pages = computed(() => {
  const delta = 2;
  const range = [];
  for (let i = 1; i <= props.lastPage; i++) {
    if (
      i === 1 ||
      i === props.lastPage ||
      (i >= props.currentPage - delta && i <= props.currentPage + delta)
    ) {
      range.push(i);
    }
  }
  return range;
});
</script>

<style scoped>
.pagination {
  display: flex;
  gap: 8px;
  justify-content: center;
  margin-top: 20px;
}
.pagination button {
  padding: 6px 12px;
  border: 1px solid #ddd;
  background: white;
  cursor: pointer;
  border-radius: 4px;
}
.pagination button.active {
  background: #0078ff;
  color: white;
  border-color: #0078ff;
}
.pagination button:disabled {
  opacity: 0.5;
  cursor: default;
}
</style>