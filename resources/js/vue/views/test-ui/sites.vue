<template>
  <page-title class="desktop d-none d-md-flex">
    <span>{{ $t('customer.objects.header') }}</span>

    <div class="controls">
      <a class="btn-archive" href="#">
        <span>{{ $t('customer.objects.archive') }}</span>
        <img src="/assets/images/heroicons/outline/archive-box-arrow-down.svg" width="24" />
      </a>

      <prime-button class="primary-alt" @click="navigateToPoliceReport">
        {{ $t('customer.objects.police_report') }}
      </prime-button>

      <prime-button class="primary" @click="createSite">
        {{ $t('customer.objects.create_object') }}
      </prime-button>
    </div>
  </page-title>

  <page-title class="mobile d-block d-md-none">
    <div>{{ $t('customer.objects.header') }}</div>

    <prime-button class="btn-create-site primary" @click="createSite">
      {{ $t('customer.objects.create_object') }}
    </prime-button>

    <div class="controls">
      <prime-button class="btn-police primary-alt" @click="navigateToPoliceReport">
        {{ $t('customer.objects.police_report') }}
      </prime-button>

      <prime-button class="btn-police secondary-alt">
        <span>{{ $t('customer.objects.archive') }}</span>
        <img src="/assets/images/heroicons/outline/archive-box-arrow-down.svg" width="24" />
      </prime-button>
    </div>

  </page-title>

  <text-field
    class="filter"
    :placeholder="$t('customer.search')"
    v-model.trim="storeSites.filter.search"
    @keydown.enter="fetchSites"
  >
    <img src="/assets/images/heroicons/outline/search.svg" width="20" />
  </text-field>

  <div class="spacer" />

  <data-table v-if="siteList.length" class="table-sites" :items="siteList">
    <template #thead>
      <th class="cell-name">{{ $t('customer.objects.table-col.name') }}</th>
      <th class="cell-address">{{ $t('customer.objects.table-col.address') }}</th>
      <th class="cell-rent">{{ $t('customer.objects.table-col.items') }}</th>
      <th class="cell-action">{{ $t('customer.objects.table-col.actions') }}</th>
    </template>

    <template #tbody="{ item }">
      <td class="cell cell-name" width="30%">
        <div class="btn-object-wrapper">
          <prime-button class="btn-object primary-alt small text-truncate" @click.stop="navigateToSite(item)">
            <img src="/assets/images/heroicons/outline/arrow-link.svg" width="16" />
            <span class="text-truncate">{{ item.name }}</span>
          </prime-button>
        </div>
      </td>
      <td class="cell cell-address" width="30%">{{ item.address }}</td>
      <td class="cell cell-rent" width="30%">{{ item.items }}</td>
      <td class="cell cell-action" width="10%">
        <action-menu :items="getActionItems(item)" />
      </td>
    </template>
  </data-table>

  <!---
  ----- Paging and load more section
  ---->
  <pagination
    v-if="siteList.length"
    v-model="paging"
    :on-click="fetchSites"
    @per-page-change="fetchSites"
  />
  
  <btn-load-more
    v-if="paging.current < paging.last"
    @click="loadMore"
  />

  <!---
  ----- Not found section
  ---->
  <not-found v-if="isNoSitesVisible">
    {{ $t('customer.objects.no_any_sites') }}
  </not-found>

  <not-found v-if="isNotFoundVisible">
    {{ $t('economy.not_found') }}
  </not-found>

  <!---
  ----- Modal dialogs section
  ---->
  <site-dialog ref="siteDialog" />

  <!---
  ----- Spinner section
  ---->
  <teleport to="body">
    <spinner v-model="$isLoading.value" />
  </teleport>
</template>

<script>
import { mapState }   from 'pinia'
import TextField      from '~/components/ui/text-field'
import DataTable      from '~/components/ui/data-table'
import ActionMenu     from '~/components/ui/action-menu'
import Pagination     from '~/components/ui/pagination'
import BtnLoadMore    from '~/components/ui/btn-load-more'
import NotFound       from '~/components/ui/not-found'
import SiteDialog     from '~/components/pages/sites/site-dialog'
import usePaging      from '~/composable/usePaging'
import useSitesStore  from '~/store/sites'
import { PageTitle, } from '~/components/pages/page-base'

// https://develithq.atlassian.net/browse/COT-2933

export default {
  name: 'Sites',

  components: {
    PageTitle,
    TextField,
    DataTable,
    ActionMenu,
    Pagination,
    BtnLoadMore,
    NotFound,
    SiteDialog,
  },

  data: () => ({
    siteDialogAction: 'createSite', // createSite // duplicateSite
  }),

  setup: () => ({
    storeSites: useSitesStore(),
    paging:     usePaging(),
  }),

  async mounted() {
    return await this.fetchSites()
  },

  computed: {
    ...mapState(useSitesStore, [
      'siteList',
      'isFilterEmpty',
    ]),
    isNoSitesVisible() {
      return !this.siteList.length && this.isFilterEmpty
    },
    isNotFoundVisible() {
      return !this.siteList.length && !this.isFilterEmpty
    },
  },

  methods: {
    async fetchSites() {
      try {
        this.paging = await this.storeSites.loadData({
          page:     this.paging.current,
          per_page: this.paging.per_page
        })
      }
      catch(err) {
        cot.toastError(err)
      }
    },

    async loadMore() {
      try {
        this.paging = await this.storeSites.loadData({
          page:     this.paging.current + 1,
          per_page: this.paging.per_page
        }, true)
      }
      catch(err) {
        cot.toastError(err)
      }
    },

    navigateToSite(site = {}) {
      window.location.href = `${this.$lang}/objects/${site.id}`
    },
    navigateToPoliceReport() {
      window.location.href=`${this.$lang}/police-report`
    },
    getActionItems(siteItem = {}) {
      return [
        {
          label: this.$t('customer.objects.edit'),
          icon: '/assets/images/heroicons/outline/pencil-square.svg',
          command: () => this.editSite(siteItem),
        },
        {
          label: this.$t('customer.objects.duplicate'),
          icon: '/assets/images/heroicons/outline/document-duplicate.svg',
          command: (id) => this.duplicateSite(siteItem),
        },
        
        {
          label: this.$t('customer.move.tool_move'),
          icon: '/assets/images/heroicons/outline/arrow-uturn-right.svg',
          command: () => this.moveTools(siteItem),
          disabled: siteItem.items <= 1
        },
        {
          label: this.$t('customer.objects.archive'),
          icon: '/assets/images/heroicons/outline/archive-box-arrow-down.svg',
          command: () => this.archiveSite(siteItem)
        },
      ]
    },
    async createSite() {
      this.$refs.siteDialog.openForCreate(() => {
        this.paging = this.storeSites.paging
      })
    },
    async editSite(siteItem = {}) {
      this.$refs.siteDialog.openForUpdate(siteItem, () => {
        this.paging = this.storeSites.paging
      })
    },
    async duplicateSite(siteItem = {}) {
      this.$refs.siteDialog.openForDuplicate(siteItem, () => {
        this.paging = this.storeSites.paging
      })
    },
    moveTools(siteItem = {}) {
      console.log('moveTools')
    },
    async archiveSite(siteItem = {}) {
      try {
        await this.storeSites.archiveSite(siteItem.id)
        this.paging = this.storeSites.paging
      }
      catch(err) {
        cot.toastError(err)
      }
    },
  }
}
</script>

<style lang="scss" scoped>
.page-title {
  &.desktop {
    .controls {
      display: flex;
      gap: 24px;

      .btn-archive {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.5rem;
        display: flex;
        align-items: center;
        gap: 8px;
      }
    }
  }

  &.mobile {
    .btn-create-site {
      width: 100%;
      margin-top: 16px;
    }

    .controls {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
      margin-top: 24px;

      .btn-police, .btn-archive {
        flex: 1 0 256px;
      }
    }
  }
}


.filter {
  width: 416px;
  margin-top: 32px;
}

.spacer {
  margin-top: 24px;
}

.table-sites {
  .cell {
    &-action {
      text-align: center;

      .icon {
        cursor: pointer;
      }
    }
  }

  .btn-object-wrapper {
    display: flex;

    .btn-object {
      flex: 0 1 400px;
      justify-content: flex-start;
      padding: 0 16px;
    }
  }
}

@media (max-width: 767px) {
  .filter {
    width: 100%;
    margin-top: 24px;
  }
}
</style>
