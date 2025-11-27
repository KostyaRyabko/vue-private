﻿<template>
  <form class="filter" @submit.prevent>
    <div class="filter-inputs">
      <text-field :label="$t('common.id')"    v-model="store.filter.id"    :placeholder="$t('contacts.enter_id')" />
      <text-field :label="$t('common.name')"  v-model="store.filter.name"  :placeholder="$t('contacts.enter_name')" />
      <text-field :label="$t('common.email')" v-model="store.filter.email" :placeholder="$t('contacts.enter_email')" />
      <text-field :label="$t('common.phone')" v-model="store.filter.phone" :placeholder="$t('contacts.enter_phone')" />

      <div class="filter-input-wrapper">
        <label>{{ $t('common.type') }}</label>
        <multi-select
          v-model="store.filter.titles"
          display="chip"
          optionLabel="label"
          scrollHeight="296px"
          :placeholder="$t('contacts.select_title')"
          :options="titles"
          :showToggleAll="false"
          :maxSelectedLabels="4"
        >
          <template v-if="selectedTitlesCount" #footer>
            <div class="p-multiselect-footer">{{ selectedTitlesStatus }}</div>
          </template>
        </multi-select>
      </div>
      
      <div class="filter-input-wrapper">
        <label>{{ $t('contacts.select_user_rights') }}</label>
        <multi-select
          v-model="store.filter.userRights"
          display="chip"
          optionLabel="label"
          scrollHeight="296px"
          :placeholder="$t('common.select_user_rights')"
          :options="userRights"
          :showToggleAll="false"
          :maxSelectedLabels="4"
        />
      </div>
    </div>
    <div class="filter-actions">
      <prime-button class="primary-alt" @click="applyFilter">{{ $t('common.apply') }}</prime-button>
      <prime-button class="secondary" @click="resetFilter">{{ $t('common.clear') }}</prime-button>
    </div>
  </form>
</template>

<script setup>
  import { ref, reactive, computed } from 'vue'
  import MultiSelect                 from 'primevue/multiselect'
  import PrimeButton                 from 'primevue/button'
  import TextField                   from '~/components/ui/text-field'
  import useContact                  from '~/composable/useContact'
  import useContactsStore            from '~/store/contacts'

  const emit = defineEmits(['filter', 'reset', 'done'])
  const store = useContactsStore()
  const { titles, userRights } = useContact()
  
  //
  // Computed
  //
  const selectedTitlesCount  = computed(() => store.filter.titles?.length || 0)
  const selectedTitlesStatus = computed(() => {
    const count = selectedTitlesCount.value
    return `${count} item${count > 1 ? 's' : '' } selected.`
  })

  //
  // Methods
  //
  function applyFilter() {
    emit('apply', 1) // always reset current page to value 1
    emit('done')
  }
  function resetFilter() {
    store.resetFilter()
    emit('reset', 1) // always reset current page to value 1
    emit('done')
  }
</script>

<style lang="scss" scoped>
.filter {
  margin-top: 24px;

  &-inputs {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(308px, 1fr));
    gap: 16px;
  }

  &-input-wrapper {
    label {
      font-size: 0.875rem;
      font-weight: 400;
      text-align: left;
      width: 100%;
      padding: 0;
    }
    .p-multiselect {
      width: 100%;
    }
  }

  &-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0 8px;
    margin-top: 16px;
  }
}
@media (max-width: 575px) {
  .btn-filter {
    &-mobile {
      display: flex;
    }
  }
  .filter {
    display: flex;
    flex-direction: column;
    justify-content: space-between;

    &-actions {
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-top: 32px;
    }
  }
}
</style>
