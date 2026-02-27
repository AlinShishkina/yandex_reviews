<template>
  <Layout>
    <div class="settings-page">
      <h1>Подключить Яндекс</h1>
      <p class="description">
        Укажите ссылку на Яндекс, пример: https://yandex.ru/maps/org/...
      </p>
      <form @submit.prevent="saveUrl" class="settings-form">
        <input
          type="url"
          v-model="yandexUrl"
          placeholder="https://yandex.ru/maps/org/..."
          required
        />
        <button type="submit" :disabled="saving">Сохранить</button>
      </form>
      <p v-if="success" class="success">Ссылка сохранена</p>
    </div>
  </Layout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useSettingsStore } from '../stores/settings';
import Layout from './Layout.vue';

const settingsStore = useSettingsStore();
const yandexUrl = ref('');
const saving = ref(false);
const success = ref(false);

onMounted(async () => {
  await settingsStore.fetchSettings();
  yandexUrl.value = settingsStore.yandexUrl;
});

const saveUrl = async () => {
  saving.value = true;
  success.value = false;
  try {
    await settingsStore.saveSettings(yandexUrl.value);
    success.value = true;
    setTimeout(() => success.value = false, 3000);
  } finally {
    saving.value = false;
  }
};
</script>

<style scoped>
.settings-page {
  max-width: 800px;
}
.settings-page h1 {
  font-size: 24px;
  margin-bottom: 16px;
}
.description {
  margin-bottom: 20px;
  color: #666;
}
.settings-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
  max-width: 480px;
}
.settings-form input {
  width: 480px;
  height: 24px;
  padding: 6px 14px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 14px;
}
.settings-form button {
  width: 128px;
  height: 25px;
  background: #0078ff;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
}
.settings-form button:disabled {
  opacity: 0.5;
}
.success {
  color: green;
  margin-top: 10px;
}
</style>