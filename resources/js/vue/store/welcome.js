import { defineStore } from 'pinia';
import api from '~/api';
import toast from '@js/components/toast';
import i18n from '@js/lang/i18n-vue';
import router from '~/routes';

const $t = i18n.global.t

export const useWelcomeStore = defineStore('welcome', {
  state: () => ({
    user: null,
    message: '',
    token: '',
    errors: '',
    loginError: '',
    forgotPasswordError: '',
  }),

  actions: {
    async getUser(token) {
      try {
        const { data } = await api.getWelcomeUser(token);
        if (data?.success) {
          this.user = data.user;
          this.token = data.token;
        } else {
          this.message = data.message;
        }
      } catch (err) {
        this.message = err.data.message;
        throw err;
      }
    },
    async savePassword(formdata) {
      try {
        const { data } = await api.postSavePassword({ token: this.token.toString(), data: formdata });
        if (data.success) {
          toast($t('welcome.password_updated'), 'success', { duration: 2000 });
          router.push({ name: 'login' });
        } else {
          toast(data.message, 'critic', { duration: 2000 });
        }
      } catch (err) {
        this.errors = err.data.message;
        throw err;
      }
    },
    async login(formdata) {
      try {
        const { data } = await api.login(formdata);
        if (data.success) {
          if (data.user.role === 'customer') window.location.href = '/';
          else window.location.href = '/seller/customers';
        } else {
          this.loginError = data.user;
        }
      } catch (err) {
        throw err;
      }
    },
    async forgotPassword(formdata) {
      try {
        const { data } = await api.forgotPassword(formdata);
        if (data.success) {
          toast(data.message, 'success', { duration: 2000 });
          router.push({ name: 'login' });
        } else {
          this.forgotPasswordError = data.message;
        }
      } catch (err) {
        throw err;
      }
    },
  },
});

export default useWelcomeStore;
