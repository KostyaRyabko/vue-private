<template>
  <div class="wrapper">
    <div v-if="loading" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
      <common-loader />
    </div>

    <template v-else>
      <v-select
        v-if="isSeller"
        class="cot-select d-block d-md-none mb-4"
        :class="{'custom-icon-tab-select': true, 'is-open': isOpen}"
        :options="tabsOptions"
        :searchable="false"
        v-model="selectedTab"
        @search:focus="isOpen = true"
        @search:blur="isOpen = false"
      >
        <template #option="option">
          <div>
            <span class="crm-company-info-tab">
              {{ option.label }}
            </span>
          </div>
        </template>
      </v-select>

      <div class="crm-company-tabs-item d-md-flex d-none flex-wrap" v-if="isSeller">
        <div>
          <router-link
            to="/wishlist"
            class="crm-company-info-tab active"
            data-show-tab="cot_lists"
          >
            {{ $t('wishlist.list_name_cot') }}
          </router-link>
        </div>
        <div>
          <router-link to="/wishlist/shared" class="crm-company-info-tab">
            {{ $t('wishlist.list_name_shared') }}
          </router-link>
        </div>
      </div>

      <div class="main-part page-box-simple" style="border-radius: 0 8px 8px 8px;">
        <div class="crm-box-top-part pb-3 flex-column flex-md-row">
          <p class="page-name">{{ $t('wishlist.list_name_favorites') }}</p>

          <div class="d-flex flex-column flex-md-row">
            <router-link to="/wishlist/archived" class="cot-button transparent mr-2 d-none d-md-flex">
              <span>{{ $t('wishlist.list_name_archived') }}</span>
              <img
                src="/assets/images/heroicons/outline/archive-box-arrow-down.svg"
                class="heroicon float-right ml-1"
                alt=""
              />
            </router-link>

            <router-link
              v-if="isSeller"
              to="/wishlist/create"
              class="cot-button gray_dark text-center"
            >
              <span>{{ $t('wishlist.create_button') }}</span>
            </router-link>

            <button
              v-else
              @click="handleCreateClick"
              class="cot-button gray_dark text-center"
            >
              <span>{{ $t('wishlist.create_button') }}</span>
            </button>

            <div class="d-flex d-md-none flex-column flex-md-row mt-3">
              <div class="d-flex flex-row justify-content-between" style="gap: 10px">
                <button
                  @click="updateSidebarOpen(true)"
                  class="cot-button d-flex d-md-none w-100 justify-content-center mb-3"
                >
                  <span class="text-center justify-content-center d-flex">
                    {{ $t('wishlist.filters') }}
                     <img
                       src="/assets/images/heroicons/outline/adjustments-horizontal.svg"
                       class="heroicon ml-2"
                       alt=""
                     />
                  </span>
                </button>
                <router-link to="/wishlist/archived" class="cot-button justify-content-center border-btn transparent mr-2 w-100">
                  <span class="text-center justify-content-center d-flex">
                    {{ $t('wishlist.list_name_archived') }}
                    <img
                      src="/assets/images/heroicons/outline/archive-box-arrow-down.svg"
                      class="heroicon ml-2"
                      alt=""
                    />
                  </span>
                </router-link>
              </div>
            </div>
          </div>
        </div>

        <template v-if="!emptyPage">
          <div class="row mb-2">
            <div class="col-md-2 mb-3 d-md-block d-none ">
              <input
                type="text"
                class="cot-input search-input"
                name="name"
                v-model=searchText
                v-on:keyup="handleInput"
                :placeholder="$t('wishlist.column_name')"
                autocomplete="off"
              />
            </div>

            <div class="col-md-2 mb-3 d-md-block d-none" v-if="isSeller">
              <div class="input-group">
                <v-select
                  :options="users"
                  id="userFilter"
                  class="cot-select"
                  :closeOnSelect="false"
                  v-model="userFilter"
                  multiple
                  :placeholder="$t('wishlist.column_created_by')"
                  value="user_id"
                >
                  <template v-slot:no-options>{{ $t('common.empty') }}</template>
                  <template #option="option">
                    <span
                      class="cot-checkbox"
                      :class="{ checked: userFilter.find(o => o.user_id === option.user_id ) }"
                    ></span>
                    <span>
                      {{ option.label }}
                    </span>
                  </template>
                </v-select>
              </div>
            </div>

            <div class="col-md-2 mb-3 d-md-block d-none" v-else>
              <div class="input-group">
                <v-select
                  :options="userTypeFilterList"
                  id="userFilter"
                  class="cot-select"
                  :closeOnSelect="false"
                  v-model="userTypeFilter"
                  multiple
                  :placeholder="$t('wishlist.column_created_by')"
                >
                  <template v-slot:no-options>{{ $t('common.empty') }}</template>
                  <template #option="option">
                    <span
                      class="cot-checkbox"
                      :class="{ checked: userTypeFilter.find(o => o.value === option.value ) }"
                    ></span>
                    <span>
                      {{ option.label }}
                    </span>
                  </template>
                </v-select>
              </div>
            </div>

            <div class="col-md-2 mb-3 d-md-block d-none" v-if="isSeller">
              <div class="input-group">
                <v-select
                  class="flex cot-select"
                  :placeholder="$t('wishlist.column_status')"
                  :options="statusFilterList"
                  v-model="statusFilter"
                />
              </div>
            </div>

            <div v-else class="col-md-2"></div>

            <div class="col-md-6 mb-3 d-md-block d-none">
              <row-select
                :currentRow="currentRow"
                :updateRow="updateRow"
              ></row-select>
            </div>
          </div>

          <div v-if="loadingTable" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
            <common-loader/>
          </div>

          <div v-else-if="categories && categories.length" class="filters-filterable-table mb-4">
            <categories-table
              :categories="categories"
              :users="users"
              :updateAction="updateWishlistData"
              :currentUser="this.userStore.currentUser"
            />
          </div>

          <div v-else class="not-found-block">
            <img src="/assets/images/match-not-found.png" alt="" class="mb-4">
            <div class="not-found-text">{{ $t('wishlist.no_data_were_found') }}</div>
          </div>


          <div
            class="d-flex d-md-none flex-row justify-content-center my-3"
            v-if="categories.length < total"
          >
            <button
              class="cot-button border-btn"
              :style="{'visibility': total > currentRow ? 'visible' : 'hidden'}"
              @click="loadMore"
            >
              {{ $t('wishlist.show_more') }}
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.99922 1.80078C8.60157 1.80078 8.27922 2.12314 8.27922 2.52078C8.27922 2.91843 8.60157 3.24078 8.99922 3.24078C12.1804 3.24078 14.7592 5.81961 14.7592 9.00078C14.7592 12.1819 12.1804 14.7608 8.99922 14.7608C5.81805 14.7608 3.23922 12.1819 3.23922 9.00078C3.23922 8.60314 2.91686 8.28078 2.51922 8.28078C2.12157 8.28078 1.79922 8.60314 1.79922 9.00078C1.79922 12.9772 5.02276 16.2008 8.99922 16.2008C12.9757 16.2008 16.1992 12.9772 16.1992 9.00078C16.1992 5.02432 12.9757 1.80078 8.99922 1.80078Z" fill="#4A6671"/>
              </svg>
            </button>
          </div>

          <div
            class="row d-none d-md-flex"
            v-if="total"
            :style="{'visibility': total > currentRow ? 'visible' : 'hidden'}"
          >
            <div class="col-12 mb-2">
              <div class="cot-vue-pagination">
                <vue-awesome-paginate
                  :total-items="total"
                  v-model="currentPage"
                  :items-per-page="currentRow"
                  :on-click="onPageClick"
                />
              </div>
            </div>
          </div>
        </template>

        <div v-else class="not-found-block text-center">
          <img src="/assets/images/match-not-found.png" alt="">
          <div class="not-found-text" v-if="isSeller">{{ $t('wishlist.list_empty') }}</div>
          <div class="not-found-text" v-else>{{ $t("wishlist.you_currently_have_no_favorite_lists") }}</div>
        </div>
      </div>

      <scroll-to-top />

      <CreateNewWishlist
        v-model="showModal"
        @click.stop
        :isShowSubtitle="isSeller"
        @ok="createNewWishlist"
        :header-text="$t('wishlist.create_new_favorite_list')"
      />
      <filter-sidebar-category
        :open.sync="showSidebar"
        :userTypeFilterList="userTypeFilterList"
        :statusFilterList="statusFilterList"
        :userFilter="userFilter"
        :users="users"
        :isSeller="isSeller"
        @apply-filters="handleFilterUpdates"
        @update:open="updateSidebarOpen"
      />
    </template>
  </div>
</template>

<script>
import { debounce }      from "lodash";

import i18n              from '@js/lang/i18n-vue';
import axios             from '@js/common/axios';
import toast             from '@js/components/toast';

import { useUserStore }  from '~/store/user';

import CommonLoader      from '~/components/ui/loading-indicator';
import ScrollToTop       from "~/components/ui/scroll-to-top";
import RowSelect         from '~/components/ui/table-rows-count-selector';
import CategoriesTable   from '~/components/pages/wishlist/categories-table.vue';
import CreateNewWishlist from "~/components/pages/wishlist/modals/create-new-wishlist.vue";
import FilterSidebarCategory from "~/components/pages/wishlist/filters-mobile/filter-sidebar-category.vue";
export default {
  name: 'WishlistCategories',

  setup() {
    return {
      userStore: useUserStore()
    };
  },

  components: {
    CreateNewWishlist,
    RowSelect,
    CommonLoader,
    CategoriesTable,
    FilterSidebarCategory,
    ScrollToTop
  },

  data() {
    return {
      loading: false,
      loadingTable: false,
      isButtonVisible: false,
      tabsOptions: [
        { label: this.$t('wishlist.list_name_cot'), link: '/wishlist' },
        { label: this.$t('wishlist.list_name_shared'), link: '/wishlist/shared' }
      ],
      selectedTab: { label: this.$t('wishlist.list_name_cot'), link: '/wishlist' },
      isOpen: false,
      showSidebar: false,
      isShowMoreVisible: false,
      showModal: false,
      emptyPage: null,

      currentPage: 1,
      currentRow: 10,
      loadedPages: [1],
      searchText: '',
      total: 0,

      categories: [],
      users: [],
      userTypeFilterList: [
        {'label': i18n.global.t('wishlist.created_by_me'), value: 'user'},
        {'label': i18n.global.t('wishlist.created_by_cot'), value: 'seller'},
      ],

      statusFilterList: [
        {'label': i18n.global.t('wishlist.status_draft'), value: 0},
        {'label': i18n.global.t('wishlist.status_public'), value: 1},
      ],

      statusFilter: null,
      userFilter: [],
      userTypeFilter: [],
    };
  },

  async mounted() {
    this.loadWishlistData((isLoading) => {
      this.loading = isLoading
    });
    await this.userStore.getUser();
  },

  computed: {
    isSeller() {
      return this.userStore.currentUser && this.userStore.currentUser.role === 'seller';
    }
  },

  watch: {
    selectedTab() {
      if(this.selectedTab.link) {
        this.$router.push(this.selectedTab.link);
      }
    },
    statusFilter() {
      this.updateWishlistData();
    },
    userFilter() {
      this.updateWishlistData();
    },
    userTypeFilter() {
      this.updateWishlistData();
    },
  },
  updated() {
    this.applyStylesToButtons();
  },

  methods: {
    updateRow(newCount) {
      this.currentRow = newCount;

      this.updateWishlistData();
    },
    handleFilterUpdates(updatedFilters) {
      this.searchText = updatedFilters.searchText;
      this.userFilter = updatedFilters.userFilter;
      this.userTypeFilter = updatedFilters.userTypeFilter;
      this.statusFilter = updatedFilters.statusFilter;
      this.showSidebar = false;
      this.updateWishlistData();
    },

    delayedQuery: debounce(function() {
      this.updateWishlistData();
    }, 400),

    handleInput() {
      if (this.searchText.length >= 3 || this.searchText.length === 0) {
        this.delayedQuery();
      }
    },

    updateWishlistData() {
      this.currentPage = 1;

      this.loadWishlistData((isLoading) => {
        this.loadingTable = isLoading
      });
    },

    updatePagination() {
      this.loadWishlistData((isLoading) => {
        this.loadingTable = isLoading
      });
    },

    loadWishlistData(loading) {
      if (loading) {
        loading(true);
      }

      axios.get(
        '/ajax/wishlist-category/list',
        {
          params: {
            search: this.searchText.length >= 3 ? this.searchText : '',
            status: this.statusFilter?.value,
            created_by: this.userFilter.map(i => i.user_id),
            created_by_type: this.userTypeFilter.map(i => i.value),
            page: this.currentPage,
            limit: this.currentRow,
          }
        },
      ).then((res) => {
        if (res.data?.success) {
          if (this.emptyPage === null) {
            this.emptyPage = !res.data.total;
          }

          if(this.isShowMoreVisible) {
            this.categories = [...this.categories, ...res.data.categories];
            this.isShowMoreVisible = false;
          } else {
            this.categories = res.data.categories;
          }
          this.total = res.data.total;
          this.users = res.data.users;
        }
      }).catch((err) => {
        let errorText = 'Error';
        if (err.response?.data?.message) {
          errorText = (err.response?.data?.message);
        }

        toast(errorText, 'critic', { duration: 2000 });

        console.error(err);
      }).finally(() => {
        if (loading) {
          loading(false);
        }
      });
    },

    handleCreateClick() {
      if (!this.isSeller) {
        this.showModal = true;
      }
    },

    createNewWishlist(listName) {
      axios.post('/ajax/wishlist-category/create', {
          name: listName
        }
      ).then((res) => {
        this.showModal = false;
        if (res.data?.success) {
          this.emptyPage = null;
          this.updateWishlistData();
          toast(this.$t('wishlist.favorite_list_was_successfully_created'), 'success', { duration: 2000 });
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      }).catch(error => {
        console.error('Error fetching wishlist categories:', error);
      });
    },

    onPageClick() {
      this.loadedPages = [this.currentPage];
      this.updatePagination();
    },

    updateSidebarOpen(value) {
      this.showSidebar = value;
    },

    loadMore() {
      this.currentPage += 1;
      this.isShowMoreVisible = true;
      if (!this.loadedPages.includes(this.currentPage)) {
        this.loadedPages.push(this.currentPage);
      }
      this.updatePagination();
    },

    applyStylesToButtons() {
      const buttons = this.$el.querySelectorAll('.paginate-buttons.number-buttons, .paginate-buttons.first-button, .paginate-buttons.last-button');
      buttons.forEach(button => {
        const pageNumber = parseInt(button.innerText, 10);
        if (this.loadedPages.includes(pageNumber)) {
          button.classList.add('disabled-page');
        } else {
          button.classList.remove('disabled-page');
        }
      });
    }
  },
}
</script>
