<template>
  <form @submit.prevent>
    <text-field
      id="name"
      :label="$t('sites.dialog.invoice_marking')"
      :placeholder="$t('sites.dialog.enter_invoice_marking')"
      :errorMessage="getErrorMessage('name')"
      v-model.trim="store.siteFormData.name"
      focus
      required
    />
    
    <text-field
      id="address"
      class="mt-3"
      :label="$t('sites.dialog.address')"
      :placeholder="$t('sites.dialog.enter_address')"
      :errorMessage="getErrorMessage('address')"
      v-model.trim="store.siteFormData.address"
      required
    />

    <text-field
      id="postcode"
      class="mt-3"
      :label="$t('sites.dialog.post')"
      :placeholder="$t('sites.dialog.enter_post')"
      :errorMessage="getErrorMessage('postnummer')"
      v-model.trim="store.siteFormData.postnummer"
      required
    />

    <text-field
      id="city"
      class="mt-3"
      :label="$t('sites.dialog.city')"
      :placeholder="$t('sites.dialog.enter_city')"
      :errorMessage="getErrorMessage('ort')"
      v-model.trim="store.siteFormData.ort"
      required
    />

    <label required>{{ $t('sites.dialog.primary_contact') }}</label>
    <prime-dropdown
      class="dropdown"
      optionLabel="name"
      scrollHeight="250px"
      :placeholder="$t('sites.dialog.select_primary_contact')"
      :autoOptionFocus="false"
      :options="store.primaryContactList"
      v-model="store.siteFormData.selectedPrimaryContact"
      @change="updateSelectedSecondaryContact"
    >
      <template #footer>
        <div class="p-dropdown-footer">
          <a class="w-100" href="#" @click.prevent="$emit('createContact')">
            <img src="/assets/images/heroicons/outline/plus-small.svg" width="24" />
            <span>{{ $t('sites.dialog.create_contact') }}</span>
          </a>
        </div>
      </template>
    </prime-dropdown>

    <label>{{ $t('sites.dialog.secondary_contact') }}</label>
    <multi-select
      ref="secondaryContactsRef"
      class="multiselect"
      optionLabel="name"
      scrollHeight="200px"
      display="chip"
      :placeholder="$t('sites.dialog.select_secondary_contact')"
      :options="secondaryContactList"
      :showToggleAll="false"
      v-model="store.siteFormData.selectedSecondaryContacts"
      @change="closeSecondaryContacts"
    >
      <template #footer>
        <div class="p-multiselect-footer">
          <a class="w-100" href="#" @click.prevent="$emit('createContact')">
            <img src="/assets/images/heroicons/outline/plus-small.svg" width="24" />
            <span>{{ $t('sites.dialog.create_contact') }}</span>
          </a>
        </div>
      </template>
    </multi-select>
  </form>
</template>

<script setup>
  import { ref, reactive, computed } from 'vue'
  import PrimeDropdown               from 'primevue/dropdown'
  import MultiSelect                 from 'primevue/multiselect'
  import TextField                   from '~/components/ui/form/input-text'
  import DataTable                   from '~/components/ui/data-table'
  import useForm                     from '~/composable/useForm'
  import useSitesStore               from '~/store/sites'
  import i18n                        from '@js/lang/i18n-vue'
  
  //
  // Data
  //
  const store = useSitesStore()
  const { errors, submit, getErrorMessage } = useForm(store)
  const secondaryContactsRef = ref(null)
  
  defineExpose({ submit })

  //
  // Computed
  //
  const secondaryContactList = computed(() =>
    store.secondaryContactList.filter(el => el.primary_id !== store.siteFormData.selectedPrimaryContact?.primary_id)
  )

  //
  // Methods
  //
  function updateSelectedSecondaryContact(e) {
    store.siteFormData.selectedSecondaryContacts = store.siteFormData.selectedSecondaryContacts.filter(
      el => el.primary_id !== store.siteFormData.selectedPrimaryContact?.primary_id
    )
  }

  function closeSecondaryContacts() {
    secondaryContactsRef.value.hide()
  }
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
    margin: 16px 0 0 0;
    padding: 0;

    &[required]::after {
      content: '*';
      color: #f00;
      margin-left: 4px;
    }
  }
  .dropdown, .multiselect {
    width: 100%;
    margin-top: 4px;
  }
  .errors {
    color: #f24a51;
    background: #fde9e9;
    margin-bottom: 24px;
    padding: 8px 16px;
  }
}

.table-secondary-contacts {
  margin-top: 24px;

  th {
    height: 40px;
    padding: 8px 16px;
  }

  td div {
    display: flex;
    justify-content: space-between;
  }
}
</style>
