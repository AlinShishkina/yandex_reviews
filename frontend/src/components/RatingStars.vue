<template>
  <div class="stars">
    <span v-for="star in 5" :key="star" class="star" :class="{ filled: star <= roundedRating }">★</span>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  rating: Number
});

const roundedRating = computed(() => Math.round(props.rating * 2) / 2);
</script>

<style scoped>
.stars {
  display: flex;
  gap: 2px;
  font-size: 24px;          
  line-height: 1;
  color: #ccc;
}
.star.filled {
  color: #FFB800;
}
</style>