<template>
  <page-wrapper :backTo="{name: 'sites'}">
    <template #back>
      {{ $t('moving_tools.back_to_sites') }}
    </template>

    <page-title v-if="currentSite?.name" class="desktop d-none d-md-flex">
      <span>{{ currentSite?.name }} ({{ currentSite?.address }})</span>
    </page-title>

    <page-subtitle>
      <span>{{ $t('moving_tools.description') }}</span>
    </page-subtitle>

    <div class="filter">
      <!---
      ----- @@@ Company selector
      ---->
      <div class="move-to-dropdown">
        <label required>{{ $t('moving_tools.move_to') }}</label>
        <prime-dropdown
          class="dropdown"
          optionLabel="full_name"
          scrollHeight="296px"
          :placeholder="$t('moving_tools.choose_site')"
          :autoOptionFocus="false"
          :options="sites"
          v-model="storeMovingTools.targetSite"
        />
      </div>

      <!---
      ----- @@@ Calendar selector
      ---->
      <div class="date-of-movement">
        <div class="move-to-datepicker">
          <label required>{{ $t('moving_tools.date_of_movement') }}</label>
          <date-picker
            class="cot-datepicker flex"
            format="yyyy-MM-dd"
            model-type="yyyy-MM-dd"
            position="left"
            :locale="$i18n.locale"
            :placeholder="$t('moving_tools.choose_date')"
            :enable-time-picker="false"
            :minDate="storeMovingTools.nextInvoiceDate"
            :maxDate="storeMovingTools.maxDate"
            :input-class-name="storeMovingTools.isSelectedDateValid ? '' : 'invalid'"
            v-model="storeMovingTools.selectedDate"
            @update:model-value="storeMovingTools.validateAll"
            auto-apply
          />
        </div>
        <div
          class="date-of-movement__remark"
          v-if="storeMovingTools.isSelectedDateValid"
          v-html="$ts('moving_tools.tools_can_be_moved', {date_from: nextInvoiceDate, date_to: maxDate})"
        />
        <div v-else class="date-of-movement__remark error">
          {{ $t('moving_tools.you_can_choose_date_between', {date_from: nextInvoiceDate, date_to: maxDate}) }}
        </div>
      </div>
    </div>
    
    <!---
    ----- @@@ Rent title
    ---->
    <page-block-title>
      {{ $t('moving_tools.rent') }}
    </page-block-title>

    <!---
    ----- @@@ Table
    ---->
    <data-table class="table-tools noselect" :items="tools">
      <template #thead>
        <th class="cell cell-check">
          <checkbox v-model="isAllToolsSelected" :binary="true" @change="toggleAllToolsSelection($event)"/>
        </th>
        <th class="cell cell-name">{{ $t('moving_tools.name') }}</th>
        <th class="cell cell-quantity">{{ $t('moving_tools.quantity') }}</th>
        <th class="cell cell-code">{{ $t('moving_tools.code') }}</th>
        <th class="cell cell-date">
          <popper arrow hover placement="top" class="d-none d-md-inline-block">
            <div class="cell-content">
              <span>{{ $t('moving_tools.date') }}</span>
              <img src="/assets/images/heroicons/outline/exclamation-circle.svg" width="24" />
            </div>
            <template #content>
              {{ $t('moving_tools.date_tooltip') }}
            </template>
          </popper>

          <popper arrow placement="top" class="d-md-none">
            <div class="cell-content">
              <span>{{ $t('moving_tools.date') }}</span>
              <img src="/assets/images/heroicons/outline/exclamation-circle.svg" width="24" />
            </div>
            <template #content>
              {{ $t('moving_tools.date_tooltip') }}
            </template>
          </popper>
        </th>
      </template>

      <template #tbody="{ item }">
        <!-- Checkbox -->
        <td class="cell cell-checkbox" :id="item.id">
          <checkbox v-model="item.isSelected" :binary="true" @update:model-value="validateTool(item)" />
        </td>

        <!-- Name -->
        <td class="cell cell-name" :class="{error: item.error}">
          <div class="d-flex flex-nowrap align-items-center">
            <!-- Error for mobile -->
            <span>
              {{ item.name }}
              <popper arrow placement="top">
                <img
                  v-if="item.error"
                  class="error-icon d-inline d-md-none"
                  src="/assets/images/heroicons/outline/exclamation-circle-red.svg"
                  width="24"
                />
                <template #content>
                  {{ $t('moving_tools.was_moved_to_the_site', {name: item.name, date: item.start}) }}
                </template>
              </popper>
            </span>
          </div>
        
          <!-- Error for desktop -->
          <div	
            class="error-message d-none d-md-block"
            v-if="item.error"
            v-html="$ts('moving_tools.was_moved_to_the_site', {name: item.name, date: item.start})"
          />
        </td>

        <!-- Quantity -->
        <td class="cell cell-quantity">
          <quantity-control v-model="item.amount" :max-value="item.max" :is-disabled="item.type !== 'loan'" />
        </td>

        <!-- Code -->
        <td class="cell cell-code">{{ item.code }}</td>
        
        <!-- Date -->
        <td class="cell cell-date">{{ item.start }}</td>
      </template>
    </data-table>

    <!---
    ----- @@@ Inline confirm
    ---->
    <inline-confirm
      :cancelText="$t('moving_tools.cancel')"
      :confirmText="$t('moving_tools.move_tools')"
      :is-confirm-disabled="isSubmitDisabled"
      @cancel="$refs.discardChangesDialog.show()"
      @confirm="submit"
    />

    <!---
    ----- @@@ Leave page confirm dialog
    ---->
    <discard-changes-dialog ref="discardChangesDialog" @discard="discard" />

    <!---
    ----- @@@ Spinner section
    ---->
    <teleport to="body">
      <spinner v-model="$isLoading.value" />
    </teleport>
  </page-wrapper>
</template>

<script>
// @@@ @js@
import { mapState }         from 'pinia'
import Popper               from "vue3-popper";
import DatePicker           from '@vuepic/vue-datepicker'
import PrimeDropdown        from 'primevue/dropdown'
import Checkbox             from 'primevue/checkbox'
import DataTable            from '~/components/ui/data-table'
import QuantityControl      from '~/components/ui/quantity-control'
import InlineConfirm        from '~/components/ui/inline-confirm'
import DiscardChangesDialog from '~/components/ui/modal/discard-changes-dialog'
import usePaging            from '~/composable/usePaging'
import useMovingToolsStore  from '~/store/moving-tools'
import {
  PageWrapper,
  PageTitle,
  PageSubtitle,
  PageBlockTitle,
} from '~/components/pages/page-base'

import '@vuepic/vue-datepicker/dist/main.css'

export default {
  name: 'MovingTools',

  // @@@ Components registration
  components: {
    PageWrapper,
    PageTitle,
    PageSubtitle,
    PageBlockTitle,
    Popper,
    DatePicker,
    PrimeDropdown,
    Checkbox,
    DataTable,
    QuantityControl,
    InlineConfirm,
    DiscardChangesDialog,
  },

  // @@@ data
  data: () => ({
    isAllToolsSelected: false,
  }),

  // @@@ setup
  setup: () => ({
    storeMovingTools: useMovingToolsStore(),
    paging:           usePaging(),
  }),

  // @@@ mounted
  async mounted() {
    this.storeMovingTools.siteId = this.$route.params.id
    return await this.fetchData()
  },

  // @@@ beforeRouteLeave
  beforeRouteLeave(to, from) {
    this.storeMovingTools.resetSelectedDate()
  },

  // @@@ computed
  computed: {
    ...mapState(useMovingToolsStore, [
      'currentSite',
      'targetSite',
      'sites',
      'tools',
      'selectedDate',
      'selectedToolsCount',
      'hasErrors',
      'errors',
      'invoiceDate',
      'nextInvoiceDate',
      'maxDate',
      'validateTool',
    ]),
    isSubmitDisabled() {
      return !this.selectedToolsCount || this.hasErrors || !this.targetSite || !this.selectedDate
    }
  },

  // @@@ watch
  watch: {
    'storeMovingTools.isAllToolsSelected'(val) {
      this.isAllToolsSelected = val
    }
  },

  // @@@ @methods@
  methods: {
    // @@@ fetchData
    async fetchData() {
      try {
        await this.storeMovingTools.loadData()
      }
      catch(err) {
        console.log(err)
        cot.toastError(err)
      }
    },

    // @@@ toggleAllToolsSelection
    toggleAllToolsSelection(e) {
      this.storeMovingTools.selectAll(this.isAllToolsSelected)
    },

    // @@@ onCheckboxChange
    onCheckboxChange(tool, isChecked) {
      this.storeMovingTools.validateTool(tool)
    },

    // @@@ discard
    async discard() {
      this.$router.push({ name: 'sites' })
    },

    // @@@ submit
    async submit() {
      try {
        await this.storeMovingTools.submit()
        cot.toastSuccess(this.$t('moving_tools.successfully_moved', {
          from: this.storeMovingTools.currentSite.name,
          to:   this.storeMovingTools.targetSite.name
        }))
      }
      catch(err) {
        console.log(err)
        cot.toastError(err)
      }
    },
  }
}
</script>

<style lang="scss" scoped>
/* @@@ @css@ */

.page-subtitle {
  font-size: 0.875rem;
}

/* @@@ filter @@ */
.filter {
  display: flex;
  gap: 16px 24px;
  margin-top: 24px;

  @media (max-width: 575px) {
    display: grid;
  }

  label {
    display: inline-block;
    margin: 0;
    padding: 0;
    position: relative;

    &[required]:after {
      content: '*';
      color: #EC1C24;
      display: block;
      position: absolute;
      right: -12px;
      top: 0;
    }
  }

  .move-to-dropdown {
    flex: 0 1 408px;
    
    .dropdown {
      width: 100%;
      margin-top: 4px;
    }
  }

  .date-of-movement {
    flex: 0 1 408px;

    .cot-datepicker {
      width: 100%;
      margin-top: 4px;

      :deep(.dp__input.invalid) {
        border: 1px solid #EC1C24;
      }
    }

    &__remark {
      font-size: 0.75rem;
      margin-top: 4px;

      &.error {
        color: #EC1C24;
      }
    }
  }
}

.page-block-title {
  margin-top: 8px;

  @media (max-width: 575px) {
    display: grid;
    margin-top: 24px;
  }
}

.selected-tools-count {
  font-size: 1rem;
  font-weight: 400;
  display: flex;
  align-items: center;
  gap: 8px;
}

/* @@@ table @@ */
.table-tools {
  margin-top: 24px;

  .cell {
    &-checkbox {
      width: 44px;
    }

    &-name {
      padding: 12px 4px;
    }

    &-content {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    &.error {
      padding: 4px 4px;

      .error-message {
        font-size: 0.75rem;
        color: #EC1C24;
      }
    }
  }
}

/* @@@ error-list @@ */
.error-list {
  margin-top: 16px;

  &__item {
    font-size: 0.875rem;
    color: #EC1C24;
    background: rgba(255, 220, 221, 0.60);
    border-radius: 4px;
    display: block;
    padding: 8px 16px;

    &:hover {
      color: #EC1C24;
    }

    &-name {
      font-weight: 700;
    }

    &:not(:first-child) {
      margin-top: 8px;
    }
  }
}
/* @@@ Popper @@ */
:deep(.popper) {
  font-size: 0.875rem;
  font-weight: 400;
  color: #415963;
  background: #F5F8FA;
  box-shadow: 0 4px 8px #00000030;
  text-align: center;
  width: 192px;

}

:deep(.popper #arrow::before) {
  background: #F5F8FA;
}
</style>
