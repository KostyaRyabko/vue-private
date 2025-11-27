<template>
  <page-wrapper>
    <!---
    ----- @@@ Title desktop
    ---->
    <page-title class="desktop d-none d-md-flex">
      <span>{{ $t('sites.header.title') }}</span>

      <div class="controls">
        <router-link class="btn-archive" :to="{name: 'archive'}">
          <span>{{ $t('sites.header.archive') }}</span>
          <img src="/assets/images/heroicons/outline/archive-box-arrow-down.svg" width="24" />
        </router-link>

        <prime-button class="primary-alt" @click="navigateToPoliceReport" :disabled="isNoSitesVisible">
          {{ $t('sites.header.police_report') }}
        </prime-button>

        <prime-button class="primary" @click="createSite">
          {{ $t('sites.header.create_site') }}
        </prime-button>
      </div>
    </page-title>

    <!---
    ----- @@@ Title mobile
    ---->
    <page-title class="mobile d-block d-md-none">
      <div>{{ $t('sites.header.title') }}</div>

      <prime-button class="btn-create-site primary" @click="createSite">
        {{ $t('sites.header.create_site') }}
      </prime-button>

      <div class="controls">
        <prime-button class="btn-police primary-alt" @click="navigateToPoliceReport">
          <span>{{ $t('sites.header.police_report') }}</span>
        </prime-button>

        <prime-button class="btn-archive secondary-alt2" @click="$router.push({name: 'archive'})">
          <img src="/assets/images/heroicons/outline/archive-box-arrow-down.svg" width="24" />
        </prime-button>
      </div>

    </page-title>

    <!---
    ----- @@@ Filter
    ---->
    <text-field
      class="filter"
      :placeholder="$t('customer.search')"
      v-model.trim="storeSites.filter.search"
      @input="onFilterChange"
    >
      <img src="/assets/images/heroicons/outline/search.svg" width="20" />
    </text-field>

    <div class="spacer" />

    <!---
    ----- @@@ Table
    ---->
    <data-table v-if="siteList.length" class="table-sites" :items="siteList">
      <template #thead>
        <th class="cell-name">{{ $t('sites.table.invoice_marking') }}</th>
        <th class="cell-address">{{ $t('sites.table.address') }}</th>
        <th class="cell-rent">{{ $t('sites.table.rent_now') }}</th>
        <th class="cell-action">{{ $t('sites.table.actions') }}</th>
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
        <td class="cell cell-address" width="30%">
          <div class="ellipsis-2-lines">{{ item.address }}</div>
        </td>
        <td class="cell cell-rent" width="30%">{{ item.items }}</td>
        <td class="cell cell-action" width="10%">
          <action-menu :items="getActionItems(item)" />
        </td>
      </template>
    </data-table>

    <!---
    ----- @@@ Paging and load more section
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
    ----- @@@ Not found section
    ---->
    <not-found v-if="isNoSitesVisible">
      {{ $t('sites.messages.no_any_sites') }}
    </not-found>

    <not-found v-if="isNotFoundVisible">
      {{ $t('sites.messages.not_found') }}
    </not-found>

    <!---
    ----- @@@ Modal dialogs section
    ---->
    <site-dialog-create ref="siteDialogCreate" />
    <site-dialog-update ref="siteDialogUpdate" />
    <site-dialog-duplicate ref="siteDialogDuplicate" />
    <archive-request-dialog ref="archiveRequestDialog" />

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
import { mapState }                from 'pinia'
import { debounce }                from "lodash";
import TextField                   from '~/components/ui/form/input-text'
import DataTable                   from '~/components/ui/data-table'
import ActionMenu                  from '~/components/ui/action-menu'
import Pagination                  from '~/components/ui/pagination'
import BtnLoadMore                 from '~/components/ui/btn-load-more'
import NotFound                    from '~/components/ui/not-found'
import SiteDialogCreate            from '~/components/pages/sites/site-dialog-create.vue'
import SiteDialogUpdate            from '~/components/pages/sites/site-dialog-update.vue'
import SiteDialogDuplicate         from '~/components/pages/sites/site-dialog-duplicate.vue'
import ArchiveRequestDialog        from '~/components/pages/sites/archive-request-dialog'
import usePaging                   from '~/composable/usePaging'
import useSiteDialog               from '~/composable/useSiteDialog'
import useSitesStore               from '~/store/sites'
import { PageWrapper, PageTitle, } from '~/components/pages/page-base'

export default {
  name: 'Sites',

  // @@@ Component registration
  components: {
    PageWrapper,
    PageTitle,
    TextField,
    DataTable,
    ActionMenu,
    Pagination,
    BtnLoadMore,
    NotFound,
    SiteDialogCreate,
    SiteDialogUpdate,
    SiteDialogDuplicate,
    ArchiveRequestDialog,
  },

  // @@@ data
  data: () => ({
    siteDialogAction: 'createSite', // createSite // duplicateSite
  }),

  // @@@ Setup
  setup: () => {
    const { fetchContacts } = useSiteDialog()
    const storeSites = useSitesStore()
    const paging = usePaging()

    return {
      storeSites,
      paging,
      fetchContacts,
    }
  },

  // @@@ mounted
  async mounted() {
    if (!this.siteList.length) {
      await this.fetchSites(1)
    }
    else {
      this.paging = this.storeSites.paging
      await this.fetchSites(this.paging.current)
    }
    
    // fetch contacts for dialogs Create, Edit, Duplicate
    await this.fetchContacts()
  },

  // @@@ computed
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

  // @@@ @methods@
  methods: {
    // @@@ fetchSites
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

    // @@@ loadMore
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

    // @@@ onFilterChange
    onFilterChange: debounce(function() {
      const search = this.storeSites.filter.search

      if (0 === search.length || search.length >= 3) {
        this.fetchSites()
      }
    }, 500),

    // @@@ navigateToSite
    navigateToSite(site = {}) {
      window.location.href = `${this.$lang}/objects/${site.id}`
    },

    // @@@ navigateToPoliceReport
    navigateToPoliceReport() {
      window.location.href=`${this.$lang}/police-report`
    },

    // @@@ getActionItems
    getActionItems(siteItem = {}) {
      return [
        {
          label: this.$t('sites.actions.edit'),
          icon: '/assets/images/heroicons/outline/pencil-square.svg',
          command: () => this.editSite(siteItem),
        },
        {
          label: this.$t('sites.actions.duplicate'),
          icon: '/assets/images/heroicons/outline/document-duplicate.svg',
          command: (id) => this.duplicateSite(siteItem),
        },
        
        {
          label: this.$t('sites.actions.move_tools'),
          icon: '/assets/images/heroicons/outline/arrow-uturn-right.svg',
          command: () => this.moveTools(siteItem),
          disabled: siteItem.items < 1 || this.siteList.length < 2
        },
        {
          label: this.$t('sites.actions.archive'),
          icon: '/assets/images/heroicons/outline/archive-box-arrow-down.svg',
          command: () => this.archiveSite(siteItem),
          disabled: siteItem.items > 0
        },
      ]
    },

    // @@@ createSite
    async createSite() {
      this.$refs.siteDialogCreate.open(() => {
        this.paging = this.storeSites.paging
      })
    },

    // @@@ editSite
    async editSite(siteItem = {}) {
      this.$refs.siteDialogUpdate.open(siteItem, () => {
        this.paging = this.storeSites.paging
      })
    },

    // @@@ duplicateSite
    async duplicateSite(siteItem = {}) {
      this.$refs.siteDialogDuplicate.open(siteItem, () => {
        this.paging = this.storeSites.paging
      })
    },

    // @@@ moveTools
    moveTools(siteItem = {}) {
      this.$router.push({ name: 'moving-tools', params: {id: siteItem.id} })
    },

    // @@@ archiveSite
    async archiveSite(siteItem = {}) {
      await this.$refs.archiveRequestDialog.open(siteItem, () => {
        this.paging = this.storeSites.paging
      })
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

      .btn-police {
        flex: 1 1 auto;
        padding: 0 16px;
      }

      .btn-archive {
        flex: 0 1 auto;
        padding: 0 16px;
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
