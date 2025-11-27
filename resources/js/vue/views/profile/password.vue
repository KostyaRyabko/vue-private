<template>
  <div class="contact-password">
    <page-title>{{ $t('profile.password') }}</page-title>
    <div class="page-title-hint">{{ $t('profile.password_rules') }}</div>

    <panel>
      <div class="panel-body__item row">
        <div class="col col-12 col-sm-8 col-md-6 col-lg-5 col-xl-3">
          <input-password
            id="old_password"
            v-model.trim="storeProfile.old_password"
            :label="$t('profile.current_password')"
            :placeholder="$t('profile.current_password')"
            :errorMessage="oldPasswordError"
            required
            focus
          />
          
          <input-password
            id="password"
            v-model.trim="storeProfile.password"
            :label="$t('profile.new_password')"
            :placeholder="$t('profile.new_password')"
            :errorMessage="passwordError"
            required
          />
          
          <input-password
            id="password_confirmation"
            v-model.trim="storeProfile.password_confirmation"
            :label="$t('profile.confirm_password')"
            :placeholder="$t('profile.confirm_password')"
            :errorMessage="confirmPasswordError"
            required
          />

          <prime-button
            class="btn-password primary"
            :disabled="!storeProfile.isUpdatePasswordButtonEnabled"
            @click="updatePassword"
          >
            {{ $t('profile.change_password') }}
          </prime-button>
        </div>
      </div>
    </panel>
  </div>
</template>

<script>
// @@@ @js@
import { PageTitle, PageSubtitle } from '~/components/pages/page-base'
import Panel                       from '~/components/ui/panel'
import InputPassword               from '~/components/ui/form/input-password'
import useProfileStore             from '~/store/profile'
import useForm                     from '~/composable/useForm'

export default {
  name: 'Password',

  // @@@ Components registration
  components: {
    PageTitle,
    PageSubtitle,
    Panel,
    InputPassword,
  },

  // @@@ Setup
  setup: () => {
    const storeProfile = useProfileStore()
    const { errors, submit, getErrorMessage } = useForm(storeProfile)

    return {
      storeProfile,
      errors,
      submit,
      getErrorMessage,
    }
  },

  computed: {
    oldPasswordError() {
      return this.getErrorMessage('old_password')
        ? this.$t(`profile.${this.getErrorMessage('old_password')}`) : ''
    },

    passwordError() {
      return this.getErrorMessage('password')
        ? this.$t(`profile.${this.getErrorMessage('password')}`) : ''
    },

    confirmPasswordError() {
      return this.getErrorMessage('password_confirmation')
        ? this.$t(`profile.${this.getErrorMessage('password_confirmation')}`) : ''
    }
  },

  // @@@ methods
  methods: {
    async updatePassword() {
      try {
        await this.submit('updatePassword')
        this.storeProfile.resetPasswordForm()

        cot.toastSuccess(
          this.$t('profile.password_updated')
        )
      }
      catch(err) {
        console.log(err)
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.page-title-hint {
  font-size: 0.875rem;
  color: #87A0A2;
  margin-top: 8px;
}

.text-field:not(:first-child) {
  margin-top: 24px;
}

.input-password:not(:first-child) {
  margin-top: 24px;
}

.btn-password {
  width: 100%;
  margin-top: 24px;
}
</style>
