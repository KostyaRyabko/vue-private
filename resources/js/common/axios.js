import { reactive } from 'vue'
import axios from 'axios';
import route from '@js/common/route';

export const isLoading = reactive({
  value: false
})

const instance = axios.create({
  withCredentials: true,
});

instance.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

instance.interceptors.request.use(
  config => {
    isLoading.value = true;
    return config;
  },

  err => {
    isLoading.value = false;
    return Promise.reject(err);
  },
);

instance.interceptors.response.use(
  res => {
    isLoading.value = false;
    return res;
  },

  err => {
    isLoading.value = false;

    if (err.response.status === 419) {
      window.location.href = route('login');
    }

    return Promise.reject(err.response);
  },
);

export default instance;
