<template>
  <div class="wrapper">
    <page-title>
      <span>{{ $t('economy.economy') }}</span>
    </page-title>
  </div>

  <div class="spacer" />

  <div v-if="!$isLoading.value && dataEconomy?.userData?.customer" class="economy-heading-line wrapper">
    <div class="heading-container wrapper">
      <div class="economy-contacts-line heading-container-padding">
        <img src="/assets/images/clarity_email-line.svg" alt="">
        <div class="contact-text-block text-center">
          {{ $t('economy.message_notif_1') }} <strong>ekonomi@cotsverige.se</strong> {{ $t('economy.message_notif_2') }}
          <strong>{{ customerMailContact }}</strong>
        </div>
      </div>
      <div v-if="isShopAdmin || isSuperAdmin || isSeller"
           class="economy-balance-section heading-container-padding flex-row justify-content-between" style="gap: 10px">
        <div class="invoices-block">
          <div class="economy-invoices-header text-left">{{ $t('economy.unpaidfaktura') }}</div>
          <div>
            <div class="invoices-summary text-left">{{ formatPriceSEK(limitsUnpaid + limitsOverdue) }}
            </div>
            <div class="vat-text text-left">{{ $t('economy.includevat') }}</div>
          </div>
        </div>

        <div class="invoices-block">
          <div class="economy-invoices-header text-left">{{ $t('economy.overdue_heading') }}</div>
          <div>
            <div class="invoices-summary text-left">{{ formatPriceSEK(limitsOverdue) }}</div>
            <div class="vat-text text-left">{{ $t('economy.includevat') }}</div>
          </div>
        </div>

        <div class="invoices-block">
          <div class="economy-invoices-header text-left">{{ $t('economy.avcredit') }}</div>
          <div>
            <div class="invoices-summary text-left">{{ formatPriceSEK(limitsLimit) }}</div>
            <div class="vat-text text-left">{{ $t('economy.includevat') }}</div>
          </div>
        </div>
      </div>
    </div>
    <div v-if="customer" class="wrapper">
      <div class="economy-company-data">
        <div
          class="economy-company-data-container">
          <div class="economy-company-data-item">
            <span class="economy-company-data-item-title">{{ $t('economy.invoice_email') }}: </span>
            {{ invoiceEmail }}
          </div>
          <div class="economy-company-data-item">
            <span class="economy-company-data-item-title">{{ $t('economy.address') }}: </span>
            {{ address }}
          </div>
          <div class="economy-company-data-item">
            <span class="economy-company-data-item-title">{{ $t('economy.zip') }}: </span>
            {{ zip }}
          </div>
          <div class="economy-company-data-item">
            <span class="economy-company-data-item-title">{{ $t('economy.city') }}: </span>
            {{ city }}
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="spacer" />

  <page-wrapper>
    <economy-filter
      v-if="!isNoStatisticVisible"
      @apply="fetchEconomy"
      @reset="fetchEconomy"
    />

    <div v-if="!invoices?.data?.length" class="spacer" />

    <data-table v-if="invoices?.data?.length" class="table-statistic" :items="invoices?.data">
      <template #thead>
        <th>{{ $t('economy.filters.invnummer') }}</th>
        <th>{{ $t('economy.filters.company') }}</th>
        <th>{{ $t('economy.filters.reference') }}</th>
        <th>{{ $t('economy.filters.duedate') }}</th>
        <th>{{ $t('economy.filters.amount') }} ({{ $t('economy.excludevat') }})</th>
        <th>{{ $t('economy.filters.ocrnum') }}</th>
        <th>{{ $t('economy.filters.status') }}</th>
        <th>{{ $t('economy.filters.type') }}</th>
        <th>{{ $t('economy.filters.action') }}</th>
      </template>

      <template #tbody="{ item }">
        <td>{{ item.number }}</td>
        <td>{{ item.formattedData.object?.name || '' }}</td>
        <td>{{ item.formattedData.object?.contact?.name || '' }}</td>
        <td>{{ item.due_date }}</td>
        <td>{{ formatPriceSEK(item.sum) }}</td>
        <td>{{ item.ocr_number }}</td>
        <td>
          <div :class="getStatusClass(item)">
            {{ getStatusText(item) }}
          </div>
        </td>
        <td :class="getTypeClass(item)">
          {{ getTypeText(item) }}
        </td>
        <td class="text-center">
          <a :href="item.formattedData.link" target="_blank">
            <img src="/assets/images/download-ico.svg" alt="">
          </a>
        </td>
      </template>
    </data-table>

    <!---
    ----- Paging and load more section
    ---->
    <pagination
      v-if="invoices.total"
      v-model="paging"
      :on-click="fetchEconomy"
      @per-page-change="fetchEconomy"
    />

    <btn-load-more
      v-if="paging.current < paging.last"
      @click="loadMore"
    />

    <!---
    ----- Not found section
    ---->
    <not-found v-if="isNoStatisticVisible">
      {{ $t('economy.not_found') }}
    </not-found>

    <not-found v-if="isNotFoundVisible">
      {{ $t('economy.not_found') }}
    </not-found>

    <!---
    ----- Spinner section
    ---->
    <teleport to="body">
      <spinner v-model="$isLoading.value" />
    </teleport>
  </page-wrapper>
</template>

<script>
import { mapState } from 'pinia';
import ActionMenu from '~/components/ui/action-menu';
import DataTable from '~/components/ui/data-table';
import SiteList from '~/components/ui/site-list';
import Pagination from '~/components/ui/pagination';
import BtnLoadMore from '~/components/ui/btn-load-more';
import NotFound from '~/components/ui/not-found';
import EconomyFilter from '~/components/pages/economy/economy-filter';
import useEconomyStore from '~/store/economy';
import usePaging from '~/composable/usePaging';

import {
  PageWrapper,
  PageTitle,
  PageSubtitle
} from '~/components/pages/page-base';

export default {
  name: 'Economy',

  components: {
    PageWrapper,
    PageTitle,
    PageSubtitle,
    DataTable,
    Pagination,
    BtnLoadMore,
    ActionMenu,
    SiteList,
    NotFound,
    EconomyFilter
  },

  setup: () => ({
    storeEconomy: useEconomyStore(),
    paging: usePaging()
  }),

  async mounted() {
    await this.fetchEconomy();
  },

  computed: {
    ...mapState(useEconomyStore, [
      'dataEconomy',
      'invoices',
      'statuses',
      'types',
      'isFilterActive',
      'customerMailContact',
      'limitsUnpaid',
      'limitsOverdue',
      'limitsLimit',
      'customer',
      'invoiceEmail',
      'address',
      'zip',
      'city',
    ]),

    isNoStatisticVisible() {
      return !this.invoices?.data?.length && !this.isFilterActive;
    },

    isNotFoundVisible() {
      return !this.invoices?.data?.length && this.isFilterActive;
    },

    isShopAdmin() {
      return this.dataEconomy.userData.web_shop_role === 1;
    },

    isSuperAdmin() {
      return this.dataEconomy.userData.is_superadmin;
    },

    isSeller() {
      return this.dataEconomy.userData.role === 'seller';
    },

    isUser() {
      return !this.isShopAdmin && !this.isSuperAdmin && !this.isSeller;
    },

    isAdmin() {
      return this.isShopAdmin || this.isSuperAdmin || this.isSeller;
    }
  },

  methods: {
    async fetchEconomy(page) {
      this.paging = await this.storeEconomy.loadData({
        page: page,
        per_page: this.paging.per_page
      });

      this.isSidebarVisible = false;
    },

    async loadMore() {
      this.paging = await this.storeEconomy.loadData({
        page: this.paging.current + 1,
        per_page: this.paging.per_page
      }, true);
    },

    formatPriceSEK(value) {
      return value.toLocaleString('sv-SE', {
        style: 'currency',
        currency: 'SEK',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
        useGrouping: true
      }).replace(',00', '');
    },

    getStatusClass(item) {
      const statusSlug = this.statuses[item.status]?.slug || 'default';
      return `list-status-item ${statusSlug}-economy-status`;
    },
    getStatusText(item) {
      const statusName = this.statuses[item.status]?.name || 'Default';
      return this.$t(`economy.filters.${statusName}`);
    },
    getTypeClass(item) {
      const type = this.types[item.type] || 'default';
      return type !== 'default' ? `${type}-type-economy` : 'type-economy';
    },
    getTypeText(item) {
      const type = this.types[item.type] || 'Default';
      return this.$t(`economy.filters.${type}`);
    }
  },

  watch: {
    isFilterActive(newValue, oldValue) {
      if (!newValue && oldValue) {
        this.fetchEconomy();
      }
    }
  }
};
</script>

<style lang="scss" scoped>

.table-statistic {
  margin-top: 32px;
}

.spacer {
  margin-top: 24px;
}

@media (max-width: 575px) {
  .page-title {
    flex-direction: column;
    align-items: stretch;

    button {
      margin-top: 16px;
    }
  }
  .table-statistic {
    margin-top: 24px;

    .cell-name .ellipsis-block {
      -webkit-line-clamp: 3;
    }
  }
}

.list-status-item {
  width: 125px;
  font-weight: 500;
  font-size: 12px;
  line-height: 16px;
  text-align: center;
  padding-top: 3px;
  padding-bottom: 3px;
  border-radius: 4px;
  color: #ffffff;
}

.paid-economy-status {
  background-color: #649E31;
}

.overdue-economy-status {
  background-color: #EC1C24;
}

.unpaid-economy-status {
  background-color: #CDCDCD;
}

.cancelled-economy-status {
  background-color: rgba(12, 99, 180, 0.7);
}

.partpaid-economy-status {
  background-color: #6f42c1;
}

.type-economy {
  color: #4A6671 !important;
}

.debet-type-economy {
  color: #649E31 !important;
}

.credit-type-economy {
  color: #EC1C24 !important;
}

.economy-company-data-item-title {
  font-sise: 24px;
  color: #4A6671;
  font-weight: 700;
}
.invoices-block {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 100%;
}
.heading-container-padding {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 24px 40px;
}
.heading-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-gap: 40px;

  @media (max-width: 768px) {
    grid-template-columns: 1fr;
    grid-gap: 16px;
  }
  .economy-invoices-header {
    color: #4A6671;
    font-size: 20px;
    font-style: normal;
    font-weight: 700;
    line-height: 24px;

    @media (max-width: 768px) {
      font-size: 16px;
    }
  }
  .invoices-summary {
    margin-top: 24.5px;
    color: #4A6671;
    font-weight: 700;
    font-size: 24px;

    @media (max-width: 768px) {
      font-size: 20px;
    }
  }
  .vat-text {
    color: rgba(74, 102, 113, 0.50);
    font-size: 16px;
    font-style: normal;
    font-weight: 400;
    line-height: 24px;
  }
  .contact-text-block {
    font-weight: 400;
    font-size: 16px;
    line-height: 1.4em;
    color: #4A6671;
    margin-top: 30px;

    strong {
      font-weight: 700;
    }
  }
}
</style>
