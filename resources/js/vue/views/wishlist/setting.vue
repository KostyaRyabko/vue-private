<template>
  <div>
    <div class="back-arrow mb-3">
      <div class="wrapper">
        <a
          v-on:click="showCancelModal = true"
          class="arrow-link cursor-pointer">
          <img
            src="/assets/images/heroicons/outline/arrow-left.svg"
            class="heroicon mr-3"
            :alt="text"
          >
          <span>{{ $t('wishlist.nav_favorite_lists') }}</span>
        </a>
      </div>
    </div>

    <div class="wrapper">
      <div v-if="loading" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
        <common-loader/>
      </div>

      <div v-else-if="wishlist" class="main-part page-box-simple">
        <div class="page-name mb-3">
          {{ $t('wishlist.settings_title') }}:

          <b v-if="!showEditNameInput" class="green-text">{{ wishlist.name }}</b>

          <span
            v-if="!showEditNameInput"
            class="edit-wishlist-name cursor-pointer ml-2"
            v-on:click="showEditNameInput = true"
          >
            <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon" alt="">
          </span>
        </div>

        <div class="row mt-3" v-if="showEditNameInput">
          <div class="col-12">
            <div class="text-left mb-4">
              <label class="required mb-1">
                {{ $t('wishlist.list_name_label') }}
                <span class="red-asterisk">*</span>
              </label>
              <input
                class="cot-input"
                :class="{'danger-border': hasNameError}"
                type="text"
                name="name"
                v-model="wishlist.name"
                autocomplete="off"
                :placeholder="$t('wishlist.enter_list_name')"
              >
              <div v-if="hasNameError" class="error-input-message">
                {{ $t('wishlist.error_is_required') }}
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-3 mb-2 mb-md-0">
            <input
              type="text"
              class="cot-input search-input"
              name="name"
              v-model=searchText
              v-on:keyup="handleInput"
              :placeholder="$t('wishlist.search_by_company_or_name')"
              autocomplete="off"
            />
          </div>
          <div class="col-md-3">
            <drop-down
              :items="[
                  { id: 'addAll', text: $t('wishlist.share_with_all_companies') },
                  { id: 'removeAll', text: $t('wishlist.stop_share_with_all_companies') },
                ]"
              :placeholder="$t('wishlist.bulk_actions')"
              :action="bulkAction"
            />
          </div>
          <div class="col-md-6 d-md-block d-none">
            <row-select
              :currentRow="currentRow"
              :updateRow="updateRow"
            ></row-select>
          </div>
        </div>

        <div v-if="loadingTable" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
          <common-loader/>
        </div>

        <companies-table
          v-else
          :companies="companies"
          :wishlistCategoryId="wishlistCategoryId"
        />

        <div class="d-flex d-md-none flex-row justify-content-center mt-2">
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

        <scroll-to-top />

        <div
          v-if="total && companies.length < total"
          class="row d-none d-md-flex"
        >
          <div class="col-12 mt-4 mb-2">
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

        <div class="row">
          <div class="col d-flex justify-content-end">
            <button
              v-on:click="showCancelModal = true"
              class="cot-button gray mr-4"
              style="border: none"
            >
              {{ $t('wishlist.cancel_button') }}
            </button>
            <button
              v-on:click="save"
              type="button"
              class="cot-button gray_dark"
            >
              {{ $t('wishlist.save_button') }}
            </button>
          </div>
        </div>

        <ConfirmPopup
          v-model="showCancelModal"
          :header-text="$t('wishlist.popup_leave_settings_title')"
          :body-text="$t('wishlist.popup_leave_settings_text', { ListName: wishlist.name })"
          @ok="() => { $router.push('/wishlist') }"
          :okButtonText="$t('wishlist.discard_button')"
          :cancelButtonText="$t('wishlist.continue_editing_button')"
        />
      </div>
    </div>
  </div>
</template>

<script>
import { debounce }   from "lodash";

import axios          from "@js/common/axios";
import toast          from "@js/components/toast";
import i18n           from '@js/lang/i18n-vue';

import RowSelect      from "~/components/ui/table-rows-count-selector";
import DropDown       from "~/components/ui/dropdown";
import CommonLoader   from "~/components/ui/loading-indicator";
import CompaniesTable from '~/components/pages/wishlist/companies-table';
import ConfirmPopup   from '~/components/pages/wishlist/modals/leave-settings.vue';
import ScrollToTop       from "~/components/ui/scroll-to-top";

export default {
  name: 'WishlistSetting',
  components: {
    DropDown,
    CommonLoader,
    RowSelect,
    CompaniesTable,
    ConfirmPopup,
    ScrollToTop
  },

  data() {
    return {
      loading: false,
      loadingTable: false,
      isShowMoreVisible: false,
      wishlist: null,
      wishlistCategoryId: 0,

      showCancelModal: false,

      name: null,
      hasNameError: false,
      showEditNameInput: false,

      currentPage: 1,
      loadedPages: [1],
      currentRow: 10,
      searchText: '',

      companies: [],
      total: 0,
    };
  },

  mounted() {
    this.wishlistCategoryId = this.$route.params.id;

    localStorage.removeItem('selectedCompany');
    localStorage.removeItem('selectedContact');

    this.loadWishlistData((isLoading) => {
      this.loading = isLoading
    });
  },

  updated() {
    this.applyStylesToButtons();
  },

  methods: {
    updateRow(newCount) {
      this.currentPage = 1;
      this.currentRow = newCount;
      this.updateCompaniesData();
    },

    onPageClick() {
      this.loadedPages = [this.currentPage];
      this.updateCompaniesData();
    },

    loadMore() {
      this.currentPage += 1;
      this.isShowMoreVisible = true;
      if (!this.loadedPages.includes(this.currentPage)) {
        this.loadedPages.push(this.currentPage);
      }
      this.updateCompaniesData();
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
      this.currentPage = 1;
      this.updateCompaniesData();
    }, 400),

    updateCompaniesData() {
      this.loadCompaniesData((isLoading) => {
        this.loadingTable = isLoading
      });
    },

    bulkAction(action) {
      if (action === 'addAll') {
        axios.get(
          '/ajax/wishlist-category/companies-ids',
        ).then((res) => {
          if (res.data?.success) {
            localStorage.setItem('selectedCompany', JSON.stringify(res.data.ids));
            localStorage.removeItem('selectedContact');
            this.updateCompaniesData();
          }
        })
      } else {
        localStorage.removeItem('selectedCompany');
        localStorage.removeItem('selectedContact');
        this.updateCompaniesData();
      }
    },

    /**
     * @param {function} [loading]
     */
    loadWishlistData(loading) {
      if (loading) {
        loading(true);
      }

      axios.get(
        '/ajax/wishlist-category/setting/' + this.wishlistCategoryId,
        {
          params: {
            search: this.searchText,
            limit: this.currentRow,
            page: this.currentPage,
          }
        }
      )
        .then((res) => {
          if (res.data?.success) {
            localStorage.setItem('selectedCompany', JSON.stringify(res.data.selectedCompany));
            localStorage.setItem('selectedContact', JSON.stringify(res.data.selectedContact));

            this.wishlist = res.data.wishlist;
            this.companies = res.data.companies;
            this.total = res.data.total;
          }
        })
        .catch((err) => {
          let errorText = 'Error';
          if (err.response?.data?.message) {
            errorText = (err.response?.data?.message);
          }

          toast(errorText, 'critic', { duration: 2000 });

          console.error(err);
        })
        .finally(() => {
          if (loading) {
            loading(false);
          }
        });
    },

    loadCompaniesData(loading) {
      if (loading) {
        loading(true);
      }

      axios.get(
        '/ajax/wishlist-category/companies',
        {
          params: {
            search: this.searchText.length >= 3 ? this.searchText : '',
            limit: this.currentRow,
            page: this.currentPage,
          }
        },
      ).then((res) => {
        if (res.data?.success) {
          if(this.isShowMoreVisible) {
            this.companies = [...this.companies, ...res.data.companies];
            this.isShowMoreVisible = false;
          } else {
            this.companies = res.data.companies;
          }
          this.total = res.data.total;
        }
      }).catch((err) => {
        let errorText = 'Error';
        if (err.response?.data?.message) {
          errorText = (err.response?.data?.message);
        }
        toast(errorText, 'critic', { duration: 2000 });
      }).finally(() => {
        if (loading) {
          loading(false);
        }
      });
    },

    save() {
      this.loading = true;
      this.hasNameError = false;

      axios.post(
        '/ajax/wishlist-category/update',
        {
          id: this.wishlist.id,
          name: this.wishlist.name,
          companiesData: JSON.parse(localStorage.getItem('selectedCompany')),
          contactsData: JSON.parse(localStorage.getItem('selectedContact')),
        }
      ).then((res) => {
        if (res.data?.success) {
          localStorage.removeItem('selectedCompany');
          localStorage.removeItem('selectedContact');

          toast(i18n.global.t('wishlist.favorite_list_was_successfully_updated'), 'success', { duration: 2000 });
          this.$router.push('/wishlist');
        } else {
          if (res.data.errors?.name) {
            this.hasNameError = true;
          }
          this.loading = false;
        }
      });
    },
  },
}
</script>
