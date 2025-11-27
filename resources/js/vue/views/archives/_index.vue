<template>
  <page-wrapper :backTo="{name: 'sites'}">
    <template #back>
      {{ $t('customer.objects.header') }}
    </template>

    <page-title>
      <span>{{ $t('customer.objects.archive_header') }}</span>
    </page-title>

    <!---
    ----- Filter
    ---->
    <text-field
      v-model.trim="storeArchives.filter.search"
      class="filter"
      :placeholder="$t('customer.search')"
      @keydown.enter="fetchArchives"
    >
      <img src="/assets/images/heroicons/outline/search.svg" width="20" />
    </text-field>

    <div class="spacer" />

    <!---
    ----- Archive Table
    ---->
    <data-table v-if="archiveList.length" class="table-sites" :items="archiveList">
      <template #thead>
        <th class="cell-name">{{ $t('customer.objects.table-col.name') }}</th>
        <th class="cell-address">{{ $t('customer.objects.table-col.address') }}</th>
        <th class="cell-action">{{ $t('customer.objects.table-col.actions') }}</th>
      </template>

      <template #tbody="{ item }">
        <td class="cell cell-name" width="45%">
          <div class="btn-object-wrapper">
            <prime-button class="btn-object primary-alt small text-truncate" @click.stop="navigateToSite(item)">
              <img src="/assets/images/heroicons/outline/arrow-link.svg" width="16" />
              <span class="text-truncate">{{ item.name }}</span>
            </prime-button>
          </div>
        </td>
        <td class="cell cell-address" width="45%">{{ item.address }}</td>
        <td class="cell cell-action" width="10%">
          <img
            class="icon"
            src="/assets/images/heroicons/outline/restore.svg"
            v-tooltip.top="$t('customer.objects.table-col.tooltip_unarchive')"
            @click.prevent="restoreArchive(item)"
          />
        </td>
      </template>
    </data-table>

    <!---
    ----- Paging and load more section
    ---->
    <pagination
      v-if="archiveList.length"
      v-model="paging"
      :on-click="fetchArchives"
      @per-page-change="fetchArchives"
    />
    
    <btn-load-more
      v-if="paging.current < paging.last"
      @click="loadMore"
    />

    <!---
    ----- Not found section
    ---->
    <not-found v-if="isNoArchivesVisible">
      {{ $t('customer.objects.no_any_sites') }}
    </not-found>

    <not-found v-if="isNotFoundVisible">
      {{ $t('economy.not_found') }}
    </not-found>

    <!---
    ----- Modal dialogs section
    ---->
    <archive-restore ref="restoreArchiveDialog" />

    <!---
    ----- Spinner section
    ---->
    <teleport to="body">
      <spinner v-model="$isLoading.value" />
    </teleport>
  </page-wrapper>
</template>

<script>
import { mapState }                from 'pinia'
import TextField                   from '~/components/ui/form/input-text'
import DataTable                   from '~/components/ui/data-table'
import NotFound                    from '~/components/ui/not-found'
import Pagination                  from '~/components/ui/pagination'
import BtnLoadMore                 from '~/components/ui/btn-load-more'
import ArchiveRestore              from '~/components/pages/archives/archive-restore'
import usePaging                   from '~/composable/usePaging'
import useArchivesStore            from '~/store/archives'
import { PageWrapper, PageTitle, } from '~/components/pages/page-base'

export default {
  name: 'Archive',

  components: {
    PageWrapper,
    PageTitle,
    TextField,
    DataTable,
    Pagination,
    BtnLoadMore,
    NotFound,
    ArchiveRestore,
  },

  data: () => ({
    siteToRestore: null,
  }),

  setup: () => ({
    storeArchives: useArchivesStore(),
    paging: usePaging(),
  }),

  mounted() {
    this.fetchArchives()
  },

  computed: {
    ...mapState(useArchivesStore, [
      'archiveList',
      'isFilterEmpty',
    ]),

    isNoArchivesVisible() {
      return !this.archiveList.length && this.isFilterEmpty
    },

    isNotFoundVisible() {
      return !this.archiveList.length && !this.isFilterEmpty
    }
  },

  methods: {
    async fetchArchives() {
      try {
        this.paging = await this.storeArchives.loadData({
          page: this.paging.current,
          per_page: this.paging.per_page
        })
      }
      catch(err) {
        cot.toastError(err)
      }
    },

    async loadMore() {
      this.paging = await this.storeArchives.loadData({
        page: this.paging.current + 1,
        per_page: this.paging.per_page
      }, true)
    },

    navigateToSite(site = {}) {
      window.location.href = `${this.$lang}/objects/${site.id}`
    },
    
    async restoreArchive(siteItem = {}) {
      await this.$refs.restoreArchiveDialog.open(siteItem, () => {
        this.paging = this.storeArchives.paging
      })
    }
  }
}
</script>

<style lang="scss" scoped>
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
