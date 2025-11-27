<template>
  <div>
    <back-arrow
      link="/wishlist"
      :text="$t('wishlist.nav_favorite_lists')"
    />

    <div class="wrapper">
      <div v-if="loading" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
        <common-loader/>
      </div>

      <template v-else>
        <div class="main-part page-box-simple">
          <div class="page-name mb-4">{{ $t('wishlist.list_name_archived') }}</div>

          <button
            @click="updateSidebarOpen(true)"
            class="cot-button d-flex d-md-none w-100 justify-content-between mb-3"
          >
            <span>{{ $t('wishlist.filters') }}</span>
            <img
              src="/assets/images/heroicons/outline/adjustments-horizontal.svg"
              class="heroicon"
              alt=""
            />
          </button>

          <template v-if="!emptyPage">
            <div class="row mb-2 d-none d-md-flex">
              <div class="col-md-2 mb-3">
                <input
                  type="text"
                  class="cot-input search-input"
                  name="name"
                  v-model="searchText"
                  v-on:keyup="handleInput"
                  :placeholder="$t('wishlist.column_name')"
                  autocomplete="off"
                />
              </div>

              <div class="col-md-2 mb-3 d-none d-md-block">
                <div class="input-group" v-if="isSeller">
                  <v-select
                    :options="filterUserList"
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

              <div class="col-md-8 mb-3 d-none d-md-block">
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
              <archived-categories-table
                :categories="categories"
                :users="users"
                :updateAction="updateWishlistData"
                :currentUser="currentUser"
              />
            </div>

            <div v-else class="not-found-block">
              <img src="/assets/images/match-not-found.png" alt="" class="mb-4">
              <div class="not-found-text">{{ $t('wishlist.no_data_were_found') }}</div>
            </div>

            <div
              class="d-flex d-md-none flex-row justify-content-center my-2"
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

            <div class="row d-none d-md-flex" v-if="total">
              <div class="col-12 mb-2">
                <div class="cot-vue-pagination">
                  <vue-awesome-paginate
                    :total-items="total"
                    v-model="currentPage"
                    :items-per-page="currentRow"
                    :on-click="updatePagination"
                  />
                </div>
              </div>
            </div>
          </template>

          <div v-else class="not-found-block">
            <img src="/assets/images/match-not-found.png" alt="" class="mb-4">
            <div class="not-found-text">{{ $t('wishlist.archived_list_empty') }}</div>
          </div>
        </div>

        <scroll-to-top />

        <filter-sidebar
          :open.sync="showSidebar"
          :filterUserList="filterUserList"
          :userFilter="userFilter"
          :isSeller="isSeller"
          @apply-filters="updateFilters"
          @update:open="updateSidebarOpen"
        />
      </template>
    </div>
  </div>
</template>

<script>
import { debounce }            from "lodash";

import route                   from "@js/common/route";
import axios                   from "@js/common/axios";
import toast                   from "@js/components/toast";

import CommonLoader            from "~/components/ui/loading-indicator";
import RowSelect               from "~/components/ui/table-rows-count-selector";
import BackArrow               from "~/components/ui/back-arrow";
import ScrollToTop               from "~/components/ui/scroll-to-top";
import ArchivedCategoriesTable from "~/components/pages/wishlist/archived-categories-table.vue";
import FilterSidebar from "~/components/pages/wishlist/filters-mobile/filter-sidebar.vue";

export default {
  name: 'WishlistArchivedCategories',

  components: {
    BackArrow,
    RowSelect,
    CommonLoader,
    ArchivedCategoriesTable,
    FilterSidebar,
    ScrollToTop
  },

  data() {
    return {
      loading: false,
      loadingTable: false,
      showSidebar: false,
      isShowMoreVisible: false,
      emptyPage: null,

      currentPage: 1,
      loadedPages: [1],
      currentRow: 10,
      searchText: '',
      total: 0,

      categories: [],
      users: [],
      filterUserList: [],

      userFilter: [],

      currentUser: null,
    };
  },

  mounted() {
    this.getCurrentUser();
    this.loadWishlistData((isLoading) => {
      this.loading = isLoading
    });
  },

  updated() {
    this.applyStylesToButtons();
  },


  computed: {
    isSeller() {
      return this.currentUser && this.currentUser.role === 'seller';
    }
  },

  watch: {
    userFilter() {
      this.updateWishlistData();
    },
  },

  methods: {
    route,

    updateRow(newCount) {
      this.currentRow = newCount;

      this.updateWishlistData();
    },

    updateFilters({ userFilter, searchText }) {
      this.userFilter = userFilter;
      this.searchText = searchText;
      this.updateSidebarOpen(false);
      this.updatePagination();
    },

    updateSidebarOpen(value) {
      this.showSidebar = value;
    },

    onPageClick() {
      this.loadedPages = [this.currentPage];
      this.updatePagination();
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
    },

    scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    },

    handleInput() {
      if (this.searchText.length >= 3 || this.searchText.length === 0) {
        this.delayedUpdateData();
      }
    },

    delayedUpdateData: debounce(function() {
      this.updateWishlistData();
    }, 400),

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
        route('ajax/wishlist-category/archived'),
        {
          params: {
            search: this.searchText.length >= 3 ? this.searchText : '',
            created_by: this.userFilter.map(i => i.user_id),
            page: this.currentPage,
            limit: this.currentRow,
          }
        },
      ).then((res) => {
        if (res.data?.success) {
          if (res.data?.real_total === 0) {
            this.emptyPage = true;
          }

          if(this.isShowMoreVisible) {
            this.categories = [...this.categories, ...res.data.categories];
            this.isShowMoreVisible = false;
          } else {
            this.categories = res.data.categories;
          }
          this.total = res.data.total;
          this.users = res.data.users;
          this.filterUserList = res.data.filterUserList;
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

    getCurrentUser() {
      axios.get('/ajax/user/current')
        .then((res) => {
          if (res.data?.success) {
            this.currentUser = res.data.currentUser;
          }
        });
    },
  },
}
</script>
