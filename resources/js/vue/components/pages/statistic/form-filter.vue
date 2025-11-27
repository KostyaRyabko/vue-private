<template>
  <form class="filter" @submit.prevent>
    <div class="filter-inputs">
        <VueDatePicker
          :locale="$i18n.locale"
          class="cot-datepicker w-100"
          format="yyyy-MM-dd"
          model-type="yyyy-MM-dd"
          :placeholder="$t('statistic.date_from')"
          :enable-time-picker="false"
          :max-date="maxDate"
          v-model="store.filter.date_from"
          auto-apply
        >
          <template #clear-icon />
        </VueDatePicker>

        <VueDatePicker
          :locale="$i18n.locale"
          class="cot-datepicker w-100"
          format="yyyy-MM-dd"
          model-type="yyyy-MM-dd"
          :placeholder="$t('statistic.date_to')"
          :enable-time-picker="false"
          :min-date="minDate"
          v-model="store.filter.date_to"
          auto-apply
        >
          <template #clear-icon />
        </VueDatePicker>
    </div>

    <div class="filter-actions">
      <prime-button class="primary-alt" @click="applyFilter">{{ $t('common.apply') }}</prime-button>
      <prime-button class="secondary" @click="resetFilter">{{ $t('common.clear') }}</prime-button>
    </div>
  </form>
</template>

<script setup>
  import { ref, computed } from 'vue';
  import PrimeButton from 'primevue/button';
  import useStatisticStore from '~/store/statistic';
  import VueDatePicker from '@vuepic/vue-datepicker';
  import '@vuepic/vue-datepicker/dist/main.css'

  const emit = defineEmits(['filter', 'reset', 'done', 'apply']);
  const store = useStatisticStore();

  //
  // Computed
  //
  const minDate = computed(() => new Date(store.filter.date_from))
  const maxDate = computed(() => new Date(store.filter.date_to))

  //
  // Methods
  //
  function applyFilter() {
    emit('apply', store.filter);
    emit('done');
  }

  function resetFilter() {
    store.resetFilter();
    emit('reset');
    emit('done');
  }
</script>

<style lang="scss" scoped>
.filter {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-top: 24px;

  &-inputs {
    display: flex;
    gap: 16px;

    @media (max-width: 767px) {
      display: grid;
    }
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
  }
}

@media (max-width: 767px) {
  .filter {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: stretch;
  }
}

@media (max-width: 575px) {
  .btn-filter {
    &-mobile {
      display: flex;
    }
  }
  .filter {
    &-actions {
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-top: 32px;
    }
  }
}
</style>
