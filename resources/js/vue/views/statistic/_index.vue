<template>
  <page-wrapper>
    <page-title>
      <span>{{ $t('statistic.header_title') }}</span>
    </page-title>

    <statistic-filter
      @apply="fetchStatistics"
      @reset="fetchStatistics"
    />

    <div v-if="!statisticsList.length" class="spacer" />

    <data-table v-if="statisticsList.length" class="table-statistic" :items="statisticsList">
      <template #thead>
        <th>{{ $t('customer.move.object') }}</th>
        <th>{{ $t('statistic.price') }}</th>
      </template>

      <template #tbody="{ item }">
        <td class="cell text-break custom-column text-nowrap w-50">
          <a :href="`${$lang}/objects/${item.object_id}`">
            <img src="/assets/images/heroicons/outline/arrow-top-right-on-square.svg" class="heroicon" alt="">
            {{ item.object }}
          </a>
        </td>
        <td class="cell w-50">{{ formatPriceSEK(item.price) }}</td>

      </template>

      <template #tfoot>
        <td colspan="2">
          {{ `${$t('statistic.total_price')}:  ` }} <span class="fw-700">{{ formatPriceSEK(totalSum) }}</span>
        </td>
      </template>
    </data-table>

    <!---
    ----- Paging and load more section
    ---->
    <pagination
      v-if="statisticsList.length"
      v-model="paging"
      :on-click="fetchStatistics"
      @per-page-change="fetchStatistics"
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
import StatisticFilter from '~/components/pages/statistic/statistic-filter';
import useStatisticStore from '~/store/statistic';
import usePaging from '~/composable/usePaging';

import {
  PageWrapper,
  PageTitle,
  PageSubtitle
} from '~/components/pages/page-base';

export default {
  name: 'Statistic',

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
    StatisticFilter
  },

  setup: () => ({
    storeStatistics: useStatisticStore(),
    paging: usePaging()
  }),

  async mounted() {
    await this.fetchStatistics();
  },

  computed: {
    ...mapState(useStatisticStore, [
      'statisticsList',
      'totalSum',
      'isFilterActive'
    ]),

    isNoStatisticVisible() {
      return !this.statisticsList.length && !this.isFilterActive;
    },

    isNotFoundVisible() {
      return !this.statisticsList.length && this.isFilterActive;
    }
  },

  methods: {
    async fetchStatistics(page) {
      this.paging = await this.storeStatistics.loadData({
        page: page,
        per_page: this.paging.per_page
      });

      this.isSidebarVisible = false;
    },

    async loadMore() {
      this.paging = await this.storeStatistics.loadData({
        page: this.paging.current + 1,
        per_page: this.paging.per_page
      }, true);
    },

    formatPriceSEK(value) {
      return value.toLocaleString('sv-SE', {
        style: 'currency',
        currency: 'SEK',
        minimumFractionDigits: 2,
        useGrouping: true
      });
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
</style>
