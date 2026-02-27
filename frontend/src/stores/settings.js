import { defineStore } from 'pinia';
import axios from 'axios';

export const useSettingsStore = defineStore('settings', {
  state: () => ({
    yandexUrl: ''
  }),
  actions: {
    async fetchSettings() {
      const response = await axios.get('/api/settings');
      this.yandexUrl = response.data.yandex_url || '';
    },
    async saveSettings(url) {
      const response = await axios.post('/api/settings', { yandex_url: url });
      this.yandexUrl = response.data.yandex_url;
    }
  }
});