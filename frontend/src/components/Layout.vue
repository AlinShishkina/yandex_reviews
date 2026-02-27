<template>
  <div class="app-layout">
    <aside class="sidebar">
      <div class="logo">
        <img :src="logoImage" alt="Daily Grow" />
        <span>Daily grow</span>
      </div>

      <div class="account-name">{{ userName }}</div>

      <div class="section-header">
        <img :src="reviewsIcon" alt="" class="section-icon" />
        <span class="section-title">Отзывы</span>
      </div>

      <nav class="nav">
        <router-link to="/reviews" class="nav-item" active-class="active">
          <span>Отзывы</span>
        </router-link>
        <router-link to="/settings" class="nav-item" active-class="active">
          <span>Настройка</span>
        </router-link>
      </nav>
    </aside>
    <main class="main-content">
      <slot />
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useAuthStore } from '../stores/auth';
import logoImage from '@/images/logo.png';
import reviewsIcon from '@/images/settings.svg';

const authStore = useAuthStore();
const userName = computed(() => authStore.user?.name || 'Пользователь');
</script>

<style scoped>
.app-layout {
  display: flex;
  min-height: 100vh;
  background: #F9FAFB;
  font-family: 'Mulish', sans-serif;
}

.sidebar {
  position: relative;
  width: 280px;
  background: #F6F8FA;
  box-shadow: 0px 4px 3px 0px #E5E5E5;
  padding: 20px 0;
}

.logo {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 0 15px 0 15px;
  font-weight: 700;
  font-size: 18px;
  margin-bottom: 15px; 
}

.logo img {
  width: 32px;
  height: 32px;
}

.account-name {
  font-family: 'Mulish', sans-serif;
  font-weight: 700;
  font-size: 16px;
  line-height: 20px;
  letter-spacing: 0.2px;
  color: #6C757D;
  width: 163px;
  height: 20px;
  margin-left: 15px;
  margin-bottom: 15px; 
  display: flex;
  align-items: center;
  justify-content: center;
}

.section-header {
  position: absolute;
  top: 120px;
  left: 16px;
  width: 249px;
  height: 52px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #FFFFFF;
  box-shadow: 0px 2px 1px 0px #00000005;
  border-radius: 12px;
}

.section-icon {
  width: 24px;
  height: 24px;
  margin-right: 5px;
}

.section-title {
  font-family: 'Mulish', sans-serif;
  font-weight: 500;
  font-size: 16px;
  line-height: 100%;
  letter-spacing: 0px;
  color: #333;
}

.nav {
  position: absolute;
  top: 203px;
  left: 16px;
  width: 249px;
}

.nav-item {
  display: block;
  width: 100%;
  height: 23px;
  line-height: 23px;
  text-align: center;
  background: transparent;
  border-radius: 12px;
  text-decoration: none;
  color: #333;
  font-family: 'Mulish', sans-serif;
  font-weight: 500;
  font-size: 16px;
  margin-bottom: 5px;
  transition: background 0.2s, box-shadow 0.2s;
  box-shadow: none;
  border-bottom: none;
}

.nav-item.active {
  background: #FFFFFF;
  box-shadow: 0px 2px 1px 0px #00000005;
  border-bottom: 1px solid #E5E5E5;
}

.main-content {
  flex: 1;
  padding: 30px;
}
</style>