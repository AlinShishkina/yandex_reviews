<template>
  <Layout>
    <div v-if="!hasUrl" class="no-url">
      <h2>Сначала укажите ссылку на Яндекс в <router-link to="/settings">настройках</router-link></h2>
    </div>
    <div v-else class="reviews-page">
      <div class="page-divider"></div>

   
      <div class="logout-container">
        <button class="logout-button" @click="handleLogout" title="Выйти">
          <img :src="logoutIcon" alt="Logout" />
        </button>
      </div>

      <div class="reviews-top">
        <div class="yandex-block">
          <img :src="yandexLogo" alt="Yandex Maps" class="yandex-icon" />
          <span class="yandex-text">Яндекс Карты</span>
        </div>

        <div class="reviews-header-row">
          <h2></h2>
          <div class="sort">
            <label>Сортировка:</label>
            <select v-model="sort" @change="fetchReviews(1)">
              <option value="desc">Сначала новые</option>
              <option value="asc">Сначала старые</option>
            </select>
          </div>
        </div>
      </div>

      <div class="reviews-content">
        <div class="reviews-list">
          <ReviewItem
            v-for="review in reviews"
            :key="review.id"
            :review="review"
          />
          <Pagination
            :current-page="meta.current_page"
            :last-page="meta.last_page"
            @page-changed="fetchReviews"
          />
        </div>

        <aside class="rating-sidebar">
          <div class="rating-card">
            <div class="rating-header">
              <span class="rating-number">{{ meta.avg_rating }}</span>
              <RatingStars :rating="meta.avg_rating" />
            </div>
            <hr class="divider" />
            <div class="total-reviews">Всего отзывов: {{ meta.total }}</div>
          </div>
        </aside>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useSettingsStore } from '../stores/settings';
import { useAuthStore } from '../stores/auth';
import Layout from './Layout.vue';
import ReviewItem from './ReviewItem.vue';
import RatingStars from './RatingStars.vue';
import Pagination from './Pagination.vue';
import axios from 'axios';
import yandexLogo from '@/images/yandex-logo.svg';
import logoutIcon from '@/images/logout.svg';

const settingsStore = useSettingsStore();
const authStore = useAuthStore();
const router = useRouter();
const hasUrl = computed(() => !!settingsStore.yandexUrl);

const reviews = ref([]);
const meta = ref({
  current_page: 1,
  last_page: 1,
  per_page: 5,
  total: 0,
  avg_rating: 0
});
const sort = ref('desc');

const fetchReviews = async (page = 1) => {
  if (!hasUrl.value) return;
  try {
    const response = await axios.get('/api/reviews', {
      params: { page, sort: sort.value }
    });
    reviews.value = response.data.data;
    meta.value = response.data.meta;
  } catch (error) {
    console.error('Ошибка загрузки отзывов', error);
  }
};

onMounted(() => {
  if (hasUrl.value) {
    fetchReviews();
  }
});

watch(() => settingsStore.yandexUrl, (newVal) => {
  if (newVal) fetchReviews();
});

const handleLogout = async () => {
  try {
    const token = localStorage.getItem('token');
    await axios.post('/api/logout', {}, {
      headers: { Authorization: `Bearer ${token}` }
    });
    localStorage.removeItem('token');
    authStore.clearUser();
    router.push('/login');
  } catch (error) {
    console.error('Ошибка выхода', error);
  }
};
</script>

<style scoped>
.reviews-page {
  max-width: 1200px;
  position: relative;
  padding-top: 100px; 
}

.page-divider {
  position: absolute;
  top: 75px;
  left: 0;
  right: 0;
  height: 1px;
  background-color: #e0e0e0;
}

.logout-container {
  position: absolute;
  top: 14px;
  right: 20px;
}

.logout-button {
  background: none;
  border: none;
  cursor: pointer;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 8px;
  background-color: #f0f0f0;
  transition: background-color 0.2s;
}

.logout-button:hover {
  background-color: #e0e0e0;
}

.logout-button img {
  width: 24px;
  height: 24px;
}

.reviews-top {
  margin-bottom: 24px;
}

.yandex-block {
  display: flex;
  align-items: center;
  gap: 4px;
  width: 130px;
  height: 30px;
  background: #FFFFFF;
  border: 1px solid #DCE4EA;
  border-radius: 8px;
  padding: 0 6px;
  box-sizing: border-box;
  margin-bottom: 8px;
}

.yandex-icon {
  width: 25px;
  height: 25px;
  object-fit: contain;
}

.yandex-text {
  font-family: 'Mulish', sans-serif;
  font-weight: 700;
  font-size: 12px;
  line-height: 1;
  color: #363740;
  white-space: nowrap;
}

.reviews-header-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.sort {
  display: flex;
  align-items: center;
  gap: 20px;
}

.reviews-content {
  display: flex;
  gap: 24px;
}

.reviews-list {
  flex: 1;
  max-width: 759px;
}

.rating-sidebar {
  width: 263px;
}

.rating-card {
  width: 263px;
  background: #FFFFFF;
  border: 1px solid #E0E7EC;
  border-radius: 12px;
  padding: 16px;
  text-align: center;
  box-sizing: border-box;
}

.rating-header {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.rating-number {
  font-family: 'Mulish', sans-serif;
  font-weight: 500;
  font-size: 40px;
  line-height: 1;
}

.divider {
  width: 240px;
  margin: 16px auto;
  border: 2px solid #F1F4F7;
}

.total-reviews {
  font-family: 'Mulish', sans-serif;
  font-weight: 700;
  font-size: 12px;
}

.no-url {
  text-align: center;
  padding: 50px;
}
</style>