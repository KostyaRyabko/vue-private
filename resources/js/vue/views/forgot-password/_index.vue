<template>
  <auth-container>
    <div class="message is-critic" v-if="emailError">
      {{ emailError }}
    </div>
    <h3 class="text-center">{{ $t('welcome.forgot-header') }}</h3>
    <form @submit.prevent="submitForgotPassword">
      <div class="form-field">
        <input-email-login
          :modelValue="email"
          @update:modelValue="email = $event"
          inputType="email"
          :error-message="storeWelcome.forgotPasswordError"
          :placeholder="$t('welcome.email')"
          required
        />
      </div>
      <button class="button is-primary w-100">{{ $t('welcome.reset_button') }}</button>
      <div class="text-center mt-3">
        <router-link to="/login">
          {{ $t('welcome.back') }}
        </router-link>
      </div>
    </form>
  </auth-container>
</template>

<script>

import useWelcomeStore from '~/store/welcome';
import InputEmailLogin from '~/components/ui/form/input-email-login';
import AuthContainer from '~/components/pages/auth-container';
import { mapState } from 'pinia';

export default {
  name: 'ForgotPassword',

  components: {
    InputEmailLogin,
    AuthContainer,
  },

  data() {
    return {
      email: '',
      emailError: '',
    };
  },

  setup: () => ({
    storeWelcome: useWelcomeStore(),
  }),

  methods: {
    async submitForgotPassword() {
      const formData = new FormData();
      formData.append('email', this.email);
      await this.storeWelcome.forgotPassword(formData);
    },
  },
};
</script>

<style scoped>
.form-field {
  margin-bottom: 15px;
}

.button {
  width: 100%;
}

.border-danger {
  border-color: red;
}

.message {
  color: red;
  margin-bottom: 10px;
}
</style>
