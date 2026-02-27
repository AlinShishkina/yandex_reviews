<template>
  <div class="review-card">
    <div class="review-header">
      <div class="review-header-left">
        <div class="review-date">{{ review.date }}</div>
        <div class="review-branch">{{ review.branch }}</div>
        <img :src="yandexLogo" alt="Yandex" class="yandex-icon" />
      </div>
      <div class="review-header-right">
        <RatingStars :rating="review.rating" />
      </div>
    </div>
    <div class="review-author">
      <span class="name">{{ review.author }}</span>
      <span class="phone">{{ review.phone }}</span>
    </div>
    <div class="review-text">{{ review.text }}</div>
  </div>
</template>

<script setup>
import yandexLogo from '@/images/yandex-logo.svg';
import RatingStars from './RatingStars.vue';

defineProps({
  review: {
    type: Object,
    required: true
  }
});
</script>

<style scoped>
.review-card {
  background: #F6F8FA;
  border-radius: 12px;
  border: 1px solid #e0e0e0;
  padding: 16px;
  margin-bottom: 16px;
  box-shadow: 0px 2px 1px 0px #00000005;
}
.review-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
}
.review-header-left {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 14px;
  color: #666;
}
.review-date {
  font-weight: 500;
}
.review-branch {
  color: #333;
}
.yandex-icon {
  width: 16px;
  height: 16px;
  margin-left: 5px; 
}
.review-header-right {
  padding-right: 10px; 
}
.review-author {
  margin-bottom: 8px;
  font-weight: 600;
}
.review-author .name {
  margin-right: 16px;
}
.review-author .phone {
  color: #666;
  font-weight: normal;
}
.review-text {
  font-size: 14px;
  line-height: 1.5;
  color: #333;
}
</style>