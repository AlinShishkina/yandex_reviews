import { createRouter, createWebHistory } from 'vue-router';
import Login from '../components/Login.vue';
import Settings from '../components/Settings.vue';
import Reviews from '../components/Reviews.vue';
import { useAuthStore } from '../stores/auth';

const routes = [
  { path: '/login', component: Login, meta: { guest: true } },
  { path: '/settings', component: Settings, meta: { requiresAuth: true } },
  { path: '/reviews', component: Reviews, meta: { requiresAuth: true } },
  { path: '/', redirect: '/reviews' }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore();
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login');
  } else if (to.meta.guest && authStore.isAuthenticated) {
    next('/reviews');
  } else {
    next();
  }
});

export default router;