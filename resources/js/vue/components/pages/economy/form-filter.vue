<template>
  <form class="filter" @submit.prevent>
    <div class="filter-inputs">
      <text-field v-model="store.filter.search" :placeholder="$t('economy.filters.search')" />

      <div class="filter-input-wrapper">
        <multi-select
          v-model="store.filter.statusesData"
          display="chip"
          optionLabel="label"
          scrollHeight="296px"
          :placeholder="$t('economy.filters.status_select')"
          :options="store.statusesOptions"
          :showToggleAll="false"
          :maxSelectedLabels="4"
        />
      </div>

      <div class="filter-input-wrapper">
        <multi-select
          v-model="store.filter.typesData"
          display="chip"
          optionLabel="label"
          scrollHeight="296px"
          :placeholder="$t('economy.filters.type_select')"
          :options="store.typesOptions"
          :showToggleAll="false"
          :maxSelectedLabels="4"
        />
      </div>
      <div class="filter-input-wrapper">
        <VueDatePicker
          :locale="$i18n.locale"
          class="cot-datepicker w-100"
          format="yyyy-MM-dd"
          model-type="yyyy-MM-dd"
          :placeholder="$t('statistic.date_to')"
          :enable-time-picker="false"
          v-model="store.filter.dateFrom"
          auto-apply
        >
          <template #clear-icon />
        </VueDatePicker>
      </div>
      <div class="filter-input-wrapper">
        <VueDatePicker
          :locale="$i18n.locale"
          class="cot-datepicker w-100"
          format="yyyy-MM-dd"
          model-type="yyyy-MM-dd"
          :placeholder="$t('statistic.date_to')"
          :enable-time-picker="false"
          v-model="store.filter.dateTo"
          auto-apply
        >
          <template #clear-icon />
        </VueDatePicker>
      </div>
    </div>
    <div class="filter-actions">
      <prime-button class="primary-alt" @click="applyFilter">{{ $t('common.apply') }}</prime-button>
      <prime-button class="secondary" @click="resetFilter">{{ $t('common.clear') }}</prime-button>
    </div>
  </form>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import MultiSelect from 'primevue/multiselect';
import TextField from '~/components/ui/text-field';
import useEconomyStore from '~/store/economy';
import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';

const emit = defineEmits(['filter', 'reset', 'done']);
const store = useEconomyStore();

//
// Computed
//
const statusesData = computed(() => store.statusesData);
const userRights = computed(() => store.userRights);
const minDate = computed(() => new Date(store.filter.date_from));
const maxDate = computed(() => new Date(store.filter.date_to));

//
// Methods
//
function applyFilter() {
  emit('apply', 1); // always reset current page to value 1
  emit('done');
}

function resetFilter() {
  store.resetFilter();
  emit('reset', 1); // always reset current page to value 1
  emit('done');
}
</script>

<style lang="scss" scoped>
.filter {
  margin-top: 24px;

  &-inputs {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(275px, 1fr));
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
