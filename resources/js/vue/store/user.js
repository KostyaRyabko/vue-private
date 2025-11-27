import { defineStore } from 'pinia';
import axios from '../../common/axios';

export const useUserStore = defineStore('user', {
  state: () => ({
    currentUser: null
  }),
  actions: {
    saveUserToLocalStorage(data) {
      localStorage.setItem('currentUser', JSON.stringify(data));
    },

    async getUser() {
      try {
        const userString = localStorage.getItem('currentUser');

        if (userString) {
          this.currentUser = JSON.parse(userString);
        } else if(!userString && !this.currentUser) {
          this.currentUser = await this.fetchUser();
        }

        return this.currentUser;
      } catch (error) {
        console.error('Error:', error);
      }
    },
    async fetchUser() {
      const response = await axios.get('/ajax/user/current');

      if (response.data?.success) {
        this.saveUserToLocalStorage(response.data.currentUser);

        return response.data.currentUser;
      }
    }
  }
});
