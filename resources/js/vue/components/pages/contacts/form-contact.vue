<template>
  <form @submit.prevent>
    <text-field
      id="name"
      :label="$t('common.name')"
      :placeholder="$t('contacts.enter_name')"
      :errorMessage="getErrorMessage('name')"
      v-model.trim="formData.name"
      required
      focus
    />
    
    <text-field
      id="email"
      class="mt-4"
      :label="$t('common.email')"
      :placeholder="$t('contacts.enter_email')"
      :errorMessage="getErrorMessage('email')"
      v-model.trim="formData.email"
      required
    />

    <text-field
      id="phone"
      class="mt-4"
      :label="$t('common.phone_number')"
      :placeholder="$t('contacts.enter_phone')"
      :errorMessage="getErrorMessage('phone_number')"
      v-model.trim="formData.phone"
      required
    />

    <label required>{{ $t('common.type') }}</label>
    <prime-dropdown
      class="dropdown"
      optionLabel="label"
      scrollHeight="296px"
      :placeholder="$t('common.select_type')"
      :autoOptionFocus="false"
      :options="titles"
      v-model="formData.title"
    />

    <template v-if="isUserRightsVisible">
      <label required>{{ $t('common.user_rights') }}</label>
      <prime-dropdown
        class="dropdown"
        optionLabel="label"
        scrollHeight="296px"
        :placeholder="$t('common.select_user_rights')"
        :autoOptionFocus="false"
        :options="userRights"
        v-model="formData.userRights"
      />
    </template>
  </form>
</template>

<script setup>
  import { ref }          from 'vue'
  import PrimeDropdown    from 'primevue/dropdown'
  import TextField        from '~/components/ui/form/input-text'
  import useForm          from '~/composable/useForm'
  import useContact       from '~/composable/useContact'
  import i18n             from '@js/lang/i18n-vue'

  const props = defineProps({
    isTypeVisible: {
      type: Boolean,
      default: true,
    },
    isUserRightsVisible: {
      type: Boolean,
      default: true,
    },
  })
  
  //
  // Data
  //
  const contact = useContact()
  const { titles, userRights, formData } = contact
  const { errors, submit, getErrorMessage } = useForm(contact)

  defineExpose({ submit })
</script>

<style lang="scss" scoped>

form {
  text-align: left;
  padding: 2px;

  label {
    font-size: 0.875rem;
    font-weight: 400;
    text-align: left;
    width: 100%;
    margin: 24px 0 0 0;
    padding: 0;

    &[required]::after {
      content: '*';
      color: #f00;
      margin-left: 4px;
    }
  }
  .dropdown {
    width: 100%;
    margin-top: 4px;
  }
}
</style>
