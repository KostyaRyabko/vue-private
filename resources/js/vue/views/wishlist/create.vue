<template>
  <div>
    <back-arrow
      link="/wishlist"
      :text="$t('wishlist.nav_favorite_lists')"
    />
    <div class="wrapper">
      <div class="main-part page-box-simple">
        <div class="page-name">
          {{ $t('wishlist.create_favorite_list_title') }}
        </div>
        <small class="page-description">{{ $t('wishlist.create_favorite_list_description') }}</small>

        <div class="row mt-3">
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
                v-model="name"
                autocomplete="off"
                :placeholder="$t('wishlist.enter_list_name')"
              >
              <div v-if="hasNameError" class="error-input-message">
                {{ $t('wishlist.error_is_required') }}
              </div>
            </div>
          </div>
          <div class="col-12 mb-2">
            <span class="page-sub-title">
              {{ $t('wishlist.share_list_with_companies') }}
            </span>
          </div>
          <div class="col-md-3 mb-3 mb-md-0">
            <input
              type="text"
              class="cot-input search-input"
              name="name"
              v-model=searchText
              v-on:keyup="handleInput"
              :placeholder="$t('wishlist.search_by_company')"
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
          <div class="col-md-6 d-none d-md-block">
            <row-select
              :currentRow="currentRow"
              :updateRow="updateRow"
            ></row-select>
          </div>
        </div>

        <div v-if="loading" class="loading-overlay text-center d-flex justify-content-center align-items-center">
          <div class="lds-ellipsis dark d-flex justify-content-center align-items-center flex-row" v-bind="$attrs">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
          </div>
        </div>

        <div v-else>
          <div class="mb-4" style="overflow-x: auto;">
            <companies-table
              :companies="companies"
            />
          </div>

          <div
            v-if="total && companies.length < total"
            class="d-flex d-md-none flex-row justify-content-center mb-4"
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

          <scroll-to-top />

          <div class="row d-none d-md-flex" v-if="total">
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

          <div class="d-flex justify-content-end mt-3 mt-md-0">
            <div class="d-flex justify-content-between justify-content-md-end w-100">
              <router-link
                to="/wishlist"
                class="cot-button gray mr-4 cot-button-mobile text-center"
                style="border: none"
              >
                {{ $t('wishlist.cancel_button') }}
              </router-link>
              <button
                type="button"
                class="cot-button gray_dark cot-button-mobile"
                v-on:click="save"
              >
                {{ $t('wishlist.save_button') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { debounce } from "lodash";

import axios          from "@js/common/axios";
import toast          from "@js/components/toast";
import i18n           from '@js/lang/i18n-vue';

import DropDown       from "~/components/ui/dropdown.vue";
import RowSelect      from "~/components/ui/table-rows-count-selector";
import BackArrow      from "~/components/ui/back-arrow.vue";
import CommonLoader   from "~/components/ui/loading-indicator";
import CompaniesTable from "~/components/pages/wishlist/companies-table.vue";
import ScrollToTop    from "~/components/ui/scroll-to-top";

export default {
  name: 'WishlistCreate',
  components: {
    DropDown,
    CommonLoader,
    BackArrow,
    RowSelect,
    CompaniesTable,
    ScrollToTop
  },

  data() {
    return {
      loading: false,
      isShowMoreVisible: false,

      name: null,
      hasNameError: false,

      currentPage: 1,
      currentRow: 10,
      loadedPages: [1],
      searchText: '',

      companies: [],
      total: 0,
    };
  },

  mounted() {
    // clear selected items after refresh page
    localStorage.removeItem('selectedCompany');
    localStorage.removeItem('selectedContact');

    this.loadCompaniesData((isLoading) => {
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
        this.loading = isLoading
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

        console.error(err);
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
        '/ajax/wishlist-category/create',
        {
          name: this.name,
          companiesData: JSON.parse(localStorage.getItem('selectedCompany')),
          contactsData: JSON.parse(localStorage.getItem('selectedContact')),
        }
      ).then((res) => {
        if (res.data?.success) {
          localStorage.removeItem('selectedCompany');
          localStorage.removeItem('selectedContact');

          toast(i18n.global.t('wishlist.favorite_list_was_successfully_created'), 'success', { duration: 2000 });
          this.$router.push('/wishlist');
        } else {
          if (res.data.errors?.name) {
            this.hasNameError = true;
          }
          this.loading = false;
        }
      });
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
  },
}
</script>
