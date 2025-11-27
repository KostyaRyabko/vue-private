<template>
  <auth-container>
    <div v-if="user" class="text-center">
      <h3>
        {{ $t('welcome.welcome') }} {{ user?.data?.name }}
      </h3>
      <p><b>{{ user?.data?.email }}</b></p>
      <p class="sub-title-welcome">{{ $t('welcome.set_password') }}:</p>
      <form @submit.prevent="submitForm">
        <div class="form-field">
          <div class="label-form-welcome">{{ $t('welcome.password') }}</div>
          <input-password-login
            :modelValue="password"
            @update:modelValue="password = $event"
            :placeholder="$t('welcome.password')"
            required
          />
        </div>
        <div class="form-field">
          <div class="label-form-welcome">{{ $t('welcome.password_confirmation') }}</div>
          <input-password-login
            :modelValue="passwordConfirmation"
            @update:modelValue="passwordConfirmation = $event"
            :placeholder="$t('welcome.password_confirmation')"
            :errorMessage="isErrorEqual ? $t('welcome.password_not_match') : errors"
            required
          />
        </div>
        <button class="button is-primary w-100" type="submit">{{ $t('welcome.login_button') }}</button>
      </form>
    </div>
    <div v-else class="wrapper">
      <div class="row">
        <div class="message is-critic  text-center" style="min-width: 300px;">{{ message }}</div>
      </div>
    </div>
    <teleport to="body">
      <spinner v-model="$isLoading.value" />
    </teleport>
  </auth-container>
</template>

<script>
import { mapState } from 'pinia';

import {
  PageTitle,
  PageSubtitle,
} from '~/components/pages/page-base';
import AuthContainer from '~/components/pages/auth-container';
import InputPasswordLogin from '~/components/ui/form/input-password-login';
import useWelcomeStore from '~/store/welcome';

export default {
  name: 'Welcome',

  components: {
    AuthContainer,
    PageTitle,
    PageSubtitle,
    InputPasswordLogin,
  },

  data: () => ({
    password: '',
    passwordConfirmation: '',
    isErrorEqual: false,
  }),

  setup: () => ({
    storeWelcome: useWelcomeStore(),
  }),

  async mounted() {
    await this.storeWelcome.getUser(this.$route.params.token);
  },

  computed: {
    ...mapState(useWelcomeStore, [
      'user',
      'message',
      'errors',
    ]),
  },

  methods: {
    async submitForm() {
      if(this.password === this.passwordConfirmation && this.password.length >= 6) {
        this.isErrorEqual = false;
        const formData = new FormData();

        formData.append('password', this.password);
        formData.append('password2', this.passwordConfirmation);

        await this.storeWelcome.savePassword(formData);
      } else {
        this.isErrorEqual = true;
      }
    },
  },
};
</script>

<style lang="scss" scoped>

.spacer {
  margin-top: 24px;
}

.sub-title-welcome {
  font-size: 16px;
  font-weight: 700;
  line-height: 24px;
  text-align: left;
  color: #415963;
}

.label-form-welcome {
  font-size: 14px;
  font-weight: 400;
  line-height: 24px;
  text-align: left;
  color: #4A6671;
  margin-bottom: 4px;
}

</style>
