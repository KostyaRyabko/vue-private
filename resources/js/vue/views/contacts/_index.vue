<template>
  <page-wrapper>
    <page-title>
      <span>{{ $t('customer.contacts.header') }}</span>
      <prime-button class="primary" @click="createContact">
        {{ $t('contacts.create_contact') }}
      </prime-button>
    </page-title>

    <!---
    ----- @@@ Filter
    ---->
    <contact-filter
      @apply="fetchContacts"
      @reset="fetchContacts"
    />

    <!---
    ----- @@@ Table
    ---->
    <data-table v-if="contactList.length" class="table-contacts" :items="contactList">
      <template #thead>
        <th>{{ $t('common.id') }}</th>
        <th>{{ $t('common.name') }}</th>
        <th>{{ $t('common.email') }}</th>
        <th>{{ $t('common.phone') }}</th>
        <th>{{ $t('common.type') }}</th>
        <th>
          <div class="cell-content">
            <span>{{ $t('common.sites') }}</span>
            <img :src="siteHeaderIcon" v-tooltip.top="$t('common.sites_tooltip')" width="24" />
          </div>
        </th>
        <th>{{ $t('common.user_rights') }}</th>
        <th>{{ $t('common.actions') }}</th>
      </template>

      <template #tbody="{ item }">
        <td class="cell">{{ item.primary_id }}</td>
        <td class="cell cell-name">
          <div class="ellipsis-block" v-tooltip.top="item.name">{{ item.name }}</div>
        </td>
        <td class="cell cell-email">
          <div class="ellipsis" v-tooltip.top="item.email">{{ item.email }}</div>
        </td>
        <td class="cell">{{ item.phone }} </td>
        <td class="cell">{{ contact.getTitle(item.type)?.label }}</td>
        <td class="cell">
          <site-list v-if="contact.getObjects(item).length" :items="contact.getObjects(item)" />
        </td>
        <td class="cell">{{ contact.getRole(item)?.label }}</td>
        <td class="cell">
          <action-menu :items="getActionItems(item)" />
        </td>
      </template>
    </data-table>

    <!---
    ----- @@@ Paging and load more section
    ---->
    <pagination
      v-if="contactList.length"
      v-model="paging"
      :on-click="fetchContacts"
      @per-page-change="fetchContacts"
    />
    
    <btn-load-more
      v-if="paging.current < paging.last"
      @click="loadMore"
    />

    <!---
    ----- @@@ Not found section
    ---->
    <not-found v-if="isNoContactsVisible">
      {{ $t('contacts.no_contacts') }}
    </not-found>

    <not-found v-if="isNotFoundVisible">
      {{ $t('economy.not_found') }}
    </not-found>

    <!---
    ----- @@@ Modal dialogs section
    ---->
    <contact-create ref="createContactDialog" />
    <!--contact-update ref="updateContactDialog" /-->
    <contact-remove ref="removeContactDialog" />
    <contact-remove-warning ref="removeContactWarningDialog" />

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
// @@@ @js@
import { mapState }         from 'pinia'
import ActionMenu           from '~/components/ui/action-menu'
import DataTable            from '~/components/ui/data-table'
import SiteList             from '~/components/ui/site-list'
import Pagination           from '~/components/ui/pagination'
import BtnLoadMore          from '~/components/ui/btn-load-more'
import NotFound             from '~/components/ui/not-found'
import ContactFilter        from '~/components/pages/contacts/contact-filter'
import ContactCreate        from '~/components/pages/contacts/contact-create'
// import ContactUpdate        from '~/components/pages/contacts/contact-update'
import ContactRemove        from '~/components/pages/contacts/contact-remove'
import ContactRemoveWarning from '~/components/pages/contacts/contact-remove-warning'
import useContactsStore     from '~/store/contacts'
import useProfileStore      from '~/store/profile'
import useSizesStore        from '~/store/sizes'
import usePaging            from '~/composable/usePaging'
import useContact           from '~/composable/useContact'

import {
  PageWrapper,
  PageTitle,
  PageSubtitle
} from '~/components/pages/page-base'

export default {
  name: 'Contacts',

  // @@@ Component registration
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
    ContactFilter,
    ContactCreate,
    // ContactUpdate,
    ContactRemove,
    ContactRemoveWarning,
  },

  // @@@ Setup
  setup: () => ({
    storeContacts: useContactsStore(),
    storeProfile:  useProfileStore(),
    storeSizes:    useSizesStore(),
    paging:        usePaging(),
    contact:       useContact(),
  }),

  // @@@ mounted
  async mounted() {
    if (!this.contactList.length) {
      return await this.fetchContacts(1)
    }
    else {
      this.paging = this.storeContacts.paging
      return await this.fetchContacts(this.paging.current)
    }
  },
  
  // @@@ computed
  computed: {
    ...mapState(useContactsStore, [
      'contacts',
      'contactList',
      'titles',
      'userRights',
      'getUserTitle',
      'getUserRole',
      'getUserObjects',
      'isFilterActive',
    ]),

    siteHeaderIcon: () => '/assets/images/heroicons/outline/exclamation-circle.svg',

    isNoContactsVisible() {
      return !this.contactList.length && !this.isFilterActive
    },

    isNotFoundVisible() {
      return !this.contactList.length && this.isFilterActive
    }
  },

  // @@@ @methods@
  methods: {
    // ---------------------------------------------------------------------------------------------
    // [ Get paginated contacts data ] @@@ fetchContacts
    // ---------------------------------------------------------------------------------------------
    async fetchContacts(page = 1) {
      this.paging = await this.storeContacts.loadData({
        page: page,
        per_page: this.paging.per_page
      })
    
      this.isSidebarVisible = false
    },

    // ---------------------------------------------------------------------------------------------
    // [ Get paginated contacts data for mobile ] @@@ loadMore
    // ---------------------------------------------------------------------------------------------
    async loadMore() {
      this.paging = await this.storeContacts.loadData({
        page: this.paging.current + 1,
        per_page: this.paging.per_page
      }, true)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Created activity ] @@@ createActivity
    // ---------------------------------------------------------------------------------------------
    createActivity(id) {
      console.log('createActivity', id)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Created new contact ] @@@ createContact
    // ---------------------------------------------------------------------------------------------
    async createContact() {
      await this.$refs.createContactDialog.open(async() =>
        this.paging = await this.storeContacts.updatePaging(+1)
      )
      await this.$refs.createContactDialog.open(async() =>
        this.paging = await this.storeContacts.updatePaging(+1)
      )
    },

    // ---------------------------------------------------------------------------------------------
    // [ Depricated. Edit existing contact ] @@@ editContact
    // ---------------------------------------------------------------------------------------------
    async editContact(contactItem = {}) {
      await this.$refs.updateContactDialog.open(contactItem, async() =>
        this.paging = await this.storeContacts.updatePaging(0)
      )
      await this.$refs.updateContactDialog.open(contactItem, async() =>
        this.paging = await this.storeContacts.updatePaging(0)
      )
    },

    // ---------------------------------------------------------------------------------------------
    // [ Delete existing contact ] @@@ deleteContact
    // ---------------------------------------------------------------------------------------------
    async deleteContact(contactItem) {
      Object.keys(contactItem.objects)?.length
        ? await this.$refs.removeContactWarningDialog.open(contactItem)
        : await this.$refs.removeContactDialog.open(contactItem, async () =>
          this.paging = await this.storeContacts.updatePaging(-1)
        )
    },

    // ---------------------------------------------------------------------------------------------
    // [ Delete items for action menu ] @@@ getActionItems
    // ---------------------------------------------------------------------------------------------
    getActionItems(contactItem = {}) {
      return [
        /*
        {
          label: this.$t('common.createActivity'),
          icon: '/assets/images/heroicons/outline/chat-bubble-left-right.svg',
          command: (id) => this.createActivity(contactItem.id),
        },
        */
        {
          label: this.$t('common.edit'),
          icon: '/assets/images/heroicons/outline/pencil-square.svg',
          // command: () => this.editContact(contactItem),
          command: () => this.navigateToEditProfile(contactItem)
        },
        {
          label: this.$t('common.sizes'),
          icon: '/assets/images/heroicons/outline/sizes.svg',
          // route: `/profile/contacts/${contactItem.id}`
          command: () => this.navigateToSizes(contactItem)
        },
        {
          label: this.$t('common.remove'),
          icon: '/assets/images/heroicons/outline/trash.svg',
          command: () => this.deleteContact(contactItem),
          disabled: this.storeProfile.isCustomer || (this.storeProfile.isAdmin && this.contact.getRole(contactItem)?.role === 'admin')
        },
      ]
    },

    // ---------------------------------------------------------------------------------------------
    // [ Navigate to User Info tab on profile page ] @@@ navigateToEditProfile
    // ---------------------------------------------------------------------------------------------
    navigateToEditProfile({ primary_id } = {}) {
      this.storeProfile.origin = 'contacts'
      this.$router.push({path: `/profile/${primary_id}`, hash: '#info'})
    },

    // ---------------------------------------------------------------------------------------------
    // [ Navigate to User Info tab on profile page ] @@@ navigateToEditProfile
    // ---------------------------------------------------------------------------------------------
    navigateToEditProfile({ primary_id } = {}) {
      this.storeProfile.origin = 'contacts'
      this.$router.push({path: `/profile/${primary_id}`, hash: '#info'})
    },

    // ---------------------------------------------------------------------------------------------
    // [ Navigate to Sizes tab on profile page ] @@@ navigateToSizes
    // ---------------------------------------------------------------------------------------------
    navigateToSizes(contactItem = {}) {
      this.storeProfile.origin = 'contacts'
      this.$router.push({path: `/profile/${contactItem.primary_id}`, hash: '#sizes'})
    },
  }
}
</script>

<style lang="scss" scoped>

.table-contacts {
  margin-top: 32px;

  .cell-content {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .cell-name, .cell-email {
    min-width: 200px;
    max-width: 220px;
    cursor: default;
  }

  .ellipsis {
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
  }

  .ellipsis-block {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    overflow: hidden;
  }
}

.cot-vue-pagination {
  margin-top: 16px;
}

@media (max-width: 575px) {
  .page-title {
    flex-direction: column;
    align-items: stretch;

    button {
      margin-top: 16px;
    }
  }
  .table-contacts {
    .cell-name .ellipsis-block {
      -webkit-line-clamp: 3;
    }
  }
}
</style>
