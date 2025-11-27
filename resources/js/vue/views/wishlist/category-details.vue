<template>
  <Breadcrumbs
    v-if="wishListCategory"
    :links="computedLinks"
    :current="wishListCategory?.name"
  />
  <div v-if="loading" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
    <common-loader />
  </div>
  <div v-else class="wrapper d-flex flex-column flex-md-row">
    <button
      @click="updateSidebarOpen(true)"
      class="cot-button d-flex d-md-none w-100 justify-content-between my-3"
    >
      <span>{{ !isArchive ? $t("wishlist.list_name_favorites") : $t('wishlist.list_name_archived') }}</span>
      <img
        src="/assets/images/heroicons/outline/chevron-right.svg"
        class="heroicon"
        alt=""
      />
    </button>
    <div class="cot-column-list d-none d-md-block">
      <div class="cot-column-list-head">
        <p class="page-title">{{ !isArchive ? $t("wishlist.list_name_favorites") : $t('wishlist.list_name_archived') }}</p>
        <input
          type="text"
          class="cot-input search-input mb-3"
          v-model=searchListText
          @input="handleInputCategory"
          :placeholder="$t('wishlist.search')"
          autocomplete="off"
        />
      </div>
      <div v-if="!isArchive" class="cot-tabs">
        <div
          @click="changeCurrentTab('my')"
          :class="{'cot-tabs-item-active': currentTab === 'my', 'cot-tabs-item': currentTab !== 'my'}">
          {{ $t('wishlist.created_by_me') }}
        </div>
        <div
          @click="changeCurrentTab('cot')"
          :class="{'cot-tabs-item-active': currentTab === 'cot', 'cot-tabs-item': currentTab !== 'cot'}">
          {{ $t('wishlist.created_by_cot') }}
        </div>
      </div>
      <div class="cot-overflow-list">
        <div
          v-for="list in currentWishlists"
          :key="list.id"
          @click="selectList(list)"
          :class="{
            'cot-list-item': true,
            'cot-list-item-active': wishListCategory?.id === list.id,
            'draft-icon': !list.published && isSeller
          }"
        >
          {{ list.name }}
        </div>
      </div>
    </div>

    <div class="cot-content-page d-flex flex-column justify-content-between">
      <div class="d-flex flex-column">
        <div class="cot-row-action">
          <input
            type="text"
            class="cot-input search-input d-none d-lg-flex"
            v-model=searchText
            @input="handleInput"
            :placeholder="$t('wishlist.search')"
            autocomplete="off"
          />
          <div class="d-flex flex-row w-100 justify-content-lg-end justify-content-between">
            <router-link
                v-if="((isSeller && wishListCategory?.published) || (!isSeller && products.length)) && !isArchive"
                class="cot-button cot-label-mobile-without-width gray_dark mr-2"
                :to="{ name: 'wishlistCart', params: {id: wishListCategory?.id }}"
            >
              {{ $t("wishlist.actions_add_list_to_cart") }}

              <svg class="heroicon ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#FFF" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
              </svg>
            </router-link>

            <button
              v-if="isArchive"
              :disabled="isActionLoading"
              class="cot-button gray_dark mr-2"
              v-on:click="showUnArchivePopup"
            >
              {{ $t("wishlist.actions_restore") }}

              <svg class="heroicon ml-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M20.75 7.5L20.1246 18.1321C20.0546 19.3214 19.0698 20.25 17.8785 20.25H7.12154C5.93022 20.25 4.94538 19.3214 4.87542 18.1321L4.25 7.5M12.499 17.2499V10.4999M12.499 10.4999L15.499 13.4999M12.499 10.4999L9.49902 13.4999M3.875 7.5H21.125C21.7463 7.5 22.25 6.99632 22.25 6.375V4.875C22.25 4.25368 21.7463 3.75 21.125 3.75H3.875C3.25368 3.75 2.75 4.25368 2.75 4.875V6.375C2.75 6.99632 3.25368 7.5 3.875 7.5Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>

            <button
              class="cot-button gray_dark mr-2 d-flex align-items-center"
              v-if="!wishListCategory?.published && !isArchive && isSeller"
              v-on:click="publishCategory"
            >
              {{ $t("wishlist.actions_publish_list") }}

              <svg class="ml-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M19.9996 2.86031L7.42815 14.2889V20.0032L10.8567 16.5746M1.71387 10.2889L19.9996 2.82031L16.7996 19.4317L1.71387 10.2889Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>

            <div/>

            <div class="d-flex flex-row">
              <router-link
                v-if="!isArchive && isSeller"
                :to="{ name: 'wishlistSetting', params: {id: wishListCategory?.id }}"
                class="cot-button transparent hover-grey p-1 d-flex align-items-center mr-2"
              >
                <small class="tooltip">
                  <img
                    src="/assets/images/heroicons/outline/cog-8-tooth.svg"
                    class="heroicon"
                    alt=""
                  />
                  <span class="tooltiptext">{{ $t("wishlist.actions_settings") }}</span>
                </small>
              </router-link>

              <button
                class="button is-none header-controls-item p-1 d-inline-block hover-grey mr-2"
                v-if="!isArchive && (isSeller || (!isSeller && currentTab === 'my'))"
                v-on:click="showArchivePopup"
              >
                <small class="tooltip">
                  <img
                    src="/assets/images/heroicons/outline/archive-box-arrow-down.svg"
                    class="heroicon"
                    alt=""
                  />
                  <span class="tooltiptext">{{ $t("wishlist.action_archive") }}</span>
                </small>
              </button>

              <button
                class="button is-none header-controls-item p-1 d-inline-block hover-grey mr-2"
                v-if="!isArchive && !isSeller && currentTab === 'my'"
                v-on:click="showModalEdit = true"
              >
                <small class="tooltip">
                  <img
                    src="/assets/images/heroicons/outline/pencil-square.svg"
                    class="heroicon"
                    alt=""
                  />
                  <span class="tooltiptext">{{ $t("wishlist.edit_favorite_lists") }}</span>
                </small>
              </button>

              <button
                class="button is-none header-controls-item p-1 d-inline-block hover-grey mr-2"
                v-if="!isArchive && !isSeller && currentTab === 'cot'"
                v-on:click="showConfirmCopyModal = true"
              >
                <small class="tooltip">
                  <img
                    src="/assets/images/heroicons/outline/document-duplicate.svg"
                    class="heroicon"
                    alt=""
                  />
                  <span class="tooltiptext">{{ $t("wishlist.actions_copy") }}</span>
                </small>
              </button>

              <button
                class="button is-none header-controls-item p-1 d-inline-block hover-grey"
                @click="isTable = !isTable"
              >
                <small class="tooltip">
                  <img
                    :src="!isTable ? '/assets/images/heroicons/solid/bars-3.svg' : '/assets/images/heroicons/solid/group_action.svg'"
                    class="heroicon"
                    style="width: 30px"
                    alt=""
                  />
                  <span v-if="isTable" class="tooltiptext tooltiptext-left">{{ $t("wishlist.cards_view_mode") }}</span>
                  <span v-else class="tooltiptext tooltiptext-left">{{ $t("wishlist.table_view_mode") }}</span>
                </small>
              </button>
            </div>
          </div>
        </div>

        <input
          type="text"
          class="cot-input search-input d-flex d-lg-none mb-4"
          v-model=searchText
          @input="handleInput"
          :placeholder="$t('wishlist.search')"
          autocomplete="off"
        />

        <div
          v-if="products.length <= 0"
          :class="products.length <= 0 ? 'd-flex' : 'd-none'"
          class="flex-column align-items-center justify-content-center w-100"
        >
          <img src="/assets/images/match-not-found.png" alt="">
          <span class="not-files">{{ $t("wishlist.you_dont_have_any_items_in_this_list") }}</span>
        </div>

        <div v-else-if="isTable" style="overflow-x: auto">
          <table class="tablesorter tablesorter-cot">
            <thead>
            <tr>
              <th data-sorter="false">{{ $t("wishlist.table_col_name") }}</th>
              <th data-sorter="false">{{ $t("wishlist.table_col_price") }}</th>
              <th data-sorter="false">{{ $t("wishlist.table_col_your_price") }}</th>
              <th data-sorter="false" style="text-align: center">{{ $t("wishlist.table_col_actions") }}</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="product in products">
              <td class="text-break custom-column text-nowrap">
                <a
                  :href="route('produkt/' + product.slug || product.id)"
                  class="cot-label-mobile"
                >
                  <img src="/assets/images/heroicons/outline/arrow-top-right-on-square.svg" class="heroicon" alt="">
                  {{ product.name }}
                </a>
              </td>
              <td class="text-nowrap">
                {{ product.price_format }} kr
              </td>
              <td class="text-nowrap">
                {{ product.user_price_format }} kr
              </td>
              <td class="text-center" style="position: relative">
                <a v-on:click="showDeletePopup(product)" class="cursor-pointer">
                  <small class="tooltip">
                    <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt="">
                    <span class="tooltiptext">{{ $t("wishlist.delete_product") }}</span>
                  </small>
                </a>
              </td>
            </tr>
            </tbody>
          </table>
        </div>

        <ProductList
          :products="products"
          @remove="showDeletePopup"
          @addToCart="addProductToCart"
          :isActionLoading="isActionLoading"
          v-else
        />
      </div>
      <ConfirmPopup
        v-model="showModal"
        :header-text="modalProps.headerText"
        :body-text="modalProps.bodyText"
        :okButtonText="modalProps.okButtonText"
        @ok="modalProps.action"
      />

      <create-new-wishlist
        v-model="showModalEdit"
        @ok="editCategory"
        :defaultValue="wishListCategory?.name"
        :header-text="$t('wishlist.edit_favorite_lists')"
        :okButtonText="$t('wishlist.save_button')"
      />

      <ConfirmPopup
        v-model="showConfirmCopyModal"
        :header-text="$t('wishlist.popup_copy_title')"
        :body-text="$t('wishlist.popup_copy_text', { ListName: wishListCategory?.name })"
        @ok="copyCategory"
        :okButtonText="$t('wishlist.copy_button')"
      />

      <div
        v-if="total && products.length < total"
        class="d-flex d-md-none flex-row justify-content-center mt-2"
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

      <div class="row mt-3 d-none d-md-flex" v-if="total">
        <div class="col-12">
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
    </div>
    <favorites-list-sidebar
      :open="showSidebar"
      :currentTab="currentTab"
      :currentWishlists="currentWishlistsMobile"
      :wishListCategory="wishListCategory"
      :isSeller="isSeller"
      :isArchive="isArchive"
      :searchText="searchText"
      @update:open="updateSidebarOpen"
      @update:changeTab="changeCurrentTabMobile"
      @update:updateSearch="updateSearchCategory"
      @apply="applyChanges"
    />
  </div>
</template>

<script>
import { debounce } from "lodash";

import i18n         from "@js/lang/i18n-vue";
import route        from "@js/common/route";
import axios        from "@js/common/axios";
import toast        from "@js/components/toast";

import { useUserStore }  from '~/store/user';

import useCart from "~/composable/cart";
import RowSelect    from "~/components/ui/table-rows-count-selector";
import Breadcrumbs  from "~/components/ui/breadcrumbs.vue";
import CommonLoader from "~/components/ui/loading-indicator";
import ConfirmPopup from "~/components/common/elements/ConfirmPopup.vue";
import ProductList from "~/components/pages/wishlist/product-list.vue";
import CreateNewWishlist from "~/components/pages/wishlist/modals/create-new-wishlist.vue";
import FavoritesListSidebar from "~/components/pages/wishlist/filters-mobile/favorites-list-sidebar.vue";
import ScrollToTop       from "~/components/ui/scroll-to-top";

export default {
  name: "WishlistPage",

  components: {
    ConfirmPopup,
    CreateNewWishlist,
    RowSelect,
    CommonLoader,
    ProductList,
    Breadcrumbs,
    FavoritesListSidebar,
    ScrollToTop
  },

  setup() {
    const { addToCart, isActionLoading } = useCart();

    return {
      userStore: useUserStore(),
      addToCart,
      isActionLoading,
    };
  },

  data() {
    return {
      loading: true,
      showModal: false,
      showModalEdit: false,
      showConfirmCopyModal: false,
      isArchive: false,
      showSidebar: false,
      isShowMoreVisible: false,
      currentTab: 'my',
      currentTabMobile: 'my',
      modalProps: {
        headerText: '',
        bodyText: '',
        action: null,
        okButtonText: ''
      },

      currentPage: 1,
      currentRow: 12,
      loadedPages: [1],
      total: 0,

      wishListCategory: null,
      myWishlists: [],
      cotWishlists: [],
      products: [],

      isTable: false,
      selectedTotal: null,
      searchListText: "",
      searchText: ""
    };
  },

  async mounted() {
    this.loadWishlistInfo(this.$route.params.id);
    this.isArchive = this.$route.query?.type === 'archive';

    if(this.$route.query?.type === 'archive') {
      this.loadWishlistDataArchive();
    } else {
      this.getWishlistByCreator();
    }
    this.getWishlistProducts();
    await this.userStore.getUser();
  },

  computed: {
    currentWishlists() {
      return this.currentTab === 'my' ? this.myWishlists : this.cotWishlists;
    },
    currentWishlistsMobile() {
      return this.currentTabMobile === 'my' ? this.myWishlists : this.cotWishlists;
    },
    isSeller() {
      return this.userStore.currentUser && this.userStore.currentUser.role === 'seller';
    },
    computedLinks() {
      const links = [{
        link: '/wishlist',
        name: this.$t('wishlist.nav_favorite_lists')
      }];

      if (this.isArchive) {
        links.push({
          link: '/wishlist/archived',
          name: this.$t('wishlist.list_name_archived')
        });
      }

      return links;
    }
  },

  watch: {
    loadedPages() {
      this.applyStylesToButtons();
    }
  },

  methods: {
    route,

    selectList(list) {
      this.wishListCategory = list;
      this.selectedTotal = null;
      this.currentPage = 1;

      this.getWishlistProducts();

      let newUrl = route("wishlist/" + list.id);

      if (this.isArchive === true) {
        newUrl += '?type=archive';
      }

      window.history.pushState({ path: newUrl }, "", newUrl);
    },

    onPageClick() {
      this.loadedPages = [this.currentPage];
      this.getWishlistProducts();
    },

    loadMore() {
      this.currentPage += 1;
      this.isShowMoreVisible = true;
      if (!this.loadedPages.includes(this.currentPage)) {
        this.loadedPages.push(this.currentPage);
      }
      this.getWishlistProducts();
    },

    applyStylesToButtons() {
      if (this.$el) {
        const buttons = this.$el?.querySelectorAll('.paginate-buttons.number-buttons, .paginate-buttons.first-button, .paginate-buttons.last-button');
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

    scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    },

    applyChanges(data) {
      this.currentWishlistsMobile = data.currentTab;
      this.wishListCategory = data.selectedList;
      this.searchListText = data.searchListText;
      this.getWishlistProducts();
    },

    updateSidebarOpen(value) {
      this.showSidebar = value;
    },

    updateSearchCategory(value) {
      this.searchListText = value;
      if (value.length >= 3 || value.length === 0) {
        this.delayedQueryCategory();
      }
    },

    updateRow(newCount) {
      this.currentPage = 1;
      this.currentRow = newCount;
    },

    filterApplyButtonOnClick() {
      this.currentPage = 1;
      this.activeFilters = {
        search: this.searchText,
        status: this.statusFilter,
        created_by: this.userFilter.map(i => i.value)
      };
    },

    filterClearButtonOnClick() {
      this.currentPage = 1;
      this.searchText = "";
      this.statusFilter = null;
      this.userFilter = [];

      this.activeFilters = {
        search: null,
        status: null,
        created_by: []
      };
    },

    changeCurrentTab(currentTab) {
      if (currentTab === this.currentTab) return false;

      this.currentTab = currentTab;

      if (this.currentWishlists.length) {
        this.selectList(this.currentWishlists[0])
      }
    },

    changeCurrentTabMobile(currentTab) {
      if (currentTab === this.currentTabMobile) return false;

      this.currentTabMobile = currentTab;
    },

    getWishlistByCreator() {
      this.loading = true;
      axios.get('/ajax/wishlist-category/list-by-creator', {
          params: { // filter params
            search: this.searchListText,
            limit: 10000
          }
        }
      ).then((res) => {
        this.loading = false;
        if (res.data?.success) {
          this.myWishlists = res.data.categories.my;
          this.cotWishlists = res.data.categories.cot;
        } else {
          this.loading = false;
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      }).catch(error => {
        this.loading = false;
        toast(error, 'critic', { duration: 2000 });
      });
    },

    getWishlistProducts() {
      axios.get(
        '/ajax/wishlist/products/' + (this.wishListCategory ? this.wishListCategory?.id : this.$route.params.id),
        {
          params: { // filter params
            search: this.searchText,
            page: this.currentPage,
            limit: 12,
          }
        }
      ).then((res) => {
        this.loading = false;
        if (res.data?.success) {
          this.total = res.data.total;

          if(this.isShowMoreVisible) {
            this.products = [...this.products, ...res.data.products.map((product) => {
              product.quantity = product?.sell_as ? 1 : product?.quantity_per_package;
              return product;
            })];
            this.isShowMoreVisible = false;
          } else {
            this.products = res.data.products.map((product) => {
              product.quantity = product?.sell_as ? 1 : product?.quantity_per_package;
              return product;
            });
          }

          if (this.selectedTotal === null && this.searchText.length === 0) {
            this.selectedTotal = this.total;
          }
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },

    delayedQuery: debounce(function() {
      this.currentPage = 1;
      this.getWishlistProducts();
    }, 700),

    handleInput() {
      if (this.searchText.length >= 3 || this.searchText.length === 0) {
        this.delayedQuery();
      }
    },

    delayedQueryCategory: debounce(function() {
      if(this.isArchive) {
        this.loadWishlistDataArchive();
      } else {
        this.getWishlistByCreator();
      }
    }, 700),

    handleInputCategory() {
      if (this.searchListText.length >= 3 || this.searchListText.length === 0) {
        this.delayedQueryCategory();
      }
    },

    showDeletePopup(item) {
      this.modalProps.headerText = i18n.global.t('wishlist.delete_product');
      if(this.isSeller && this.selectedTotal <= 1 && this.wishListCategory?.published) {
        this.modalProps.bodyText = i18n.global.t("wishlist.delete_last_product");
      } else {
        this.modalProps.bodyText = i18n.global.t('wishlist.confirm_delete_product', {
          ItemName: item?.name,
          FavoriteListName: this.wishListCategory?.name,
        });
      }
      this.modalProps.okButtonText = i18n.global.t('wishlist.delete_button');
      this.modalProps.action = () => this.deleteProduct(item);
      this.showModal = true;
    },

    showArchivePopup() {
      this.modalProps.headerText = i18n.global.t('wishlist.popup_archive_title');
      this.modalProps.bodyText = i18n.global.t('wishlist.popup_archive_text', {
        ListName: this.wishListCategory?.name,
      });
      this.modalProps.okButtonText = i18n.global.t('wishlist.action_archive');
      this.modalProps.action = () => this.archiveCategory();
      this.showModal = true;
    },

    showUnArchivePopup() {
      this.modalProps.headerText = i18n.global.t('wishlist.actions_restore');
      this.modalProps.bodyText = i18n.global.t('wishlist.popup_restore', { ListName: this.wishListCategory?.name });
      this.modalProps.okButtonText = i18n.global.t('wishlist.restore_button');
      this.modalProps.action = () => this.archiveCategory();
      this.showModal = true;
    },

    deleteProduct(product) {
      this.loading = true;

      axios.post(
        '/ajax/wishlist/delete-product',
        {
          wishlist_category_id: this.wishListCategory?.id,
          product_primary_id: product?.primary_id,
        }
      ).then((res) => {
        this.loading = false;
        if (res.data.success) {
          this.showModal = false;
          this.selectedTotal = null;
          this.total = this.total - 1;
          if (this.total <= (this.currentPage - 1) * this.currentRow && this.currentPage !== 1) {
            this.currentPage -= 1;
            this.getWishlistProducts();
          }

          toast(this.$t('wishlist.item_name_was_deleted', { ItemName: product?.name }), 'success', { duration: 2000 });
          this.getWishlistProducts();
          if (this.isSeller && this.products.length <= 1 && this.wishListCategory?.published) {
            this.unPublishCategory();
          }
        }
      });
    },

    unPublishCategory() {
      axios.post(
        '/ajax/wishlist-category/publish',
        {
          id: this.wishListCategory?.id,
        }
      ).then((res) => {
        if (res.data?.success) {
          this.wishListCategory.published = false;
        }
      });
    },

    publishCategory() {
      axios.post(
        '/ajax/wishlist-category/publish',
        {
          id: this.wishListCategory?.id,
        }
      ).then((res) => {
        if (res.data?.success) {
          toast('Success', 'success', { duration: 2000 });
          this.wishListCategory.published = true;
        } else if (res.data?.error === 'empty_product_list') {
          toast(i18n.global.t('wishlist.empty_product_list'), 'info', { duration: 2000 });
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },

    archiveCategory() {
      axios.post(
        '/ajax/wishlist-category/archive',
        {
          id: this.wishListCategory?.id,
        }
      ).then((res) => {
        if (res.data?.success) {
          toast(
            i18n.global.t('wishlist.favorite_list_was_successfully_archived', { ListName: this.wishListCategory?.name }),
            'success',
            { duration: 2000 }
          );

          this.$router.push({ name: 'wishlist' });
        } else {
          let errorText = 'Error';
          this.showModal = false;
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },

    editCategory(name) {
      axios.post(
        '/ajax/wishlist-category/update',
        {
          id: this.wishListCategory?.id,
          name: name,
        }
      ).then((res) => {
        this.showModalEdit = false;
        if (res.data?.success) {
          this.wishListCategory.name = name;
          const listToUpdate = this.currentWishlists.find(list => list.id === this.wishListCategory?.id);
          if (listToUpdate) {
            listToUpdate.name = name;
          }
          toast(i18n.global.t('wishlist.favorite_list_was_successfully_updated'), 'success', { duration: 2000 });
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },

    loadWishlistDataArchive() {
      axios.get(
        route('ajax/wishlist-category/archived'),
        {
          params: {
            search: this.searchText.length >= 3 ? this.searchText : '',
            page: this.currentPage,
            limit: 12,
          }
        },
      ).then((res) => {
        if (res.data?.success) {
          this.myWishlists = res.data.categories;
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
        this.loading = false;
      });
    },

    loadWishlistInfo(id) {
      axios
        .get( '/ajax/wishlist-category/' + id)
        .then((res) => {
          if (res.data.success) {
            this.wishListCategory = res.data.wishlist;
            if (this.wishListCategory.user_id !== this.userStore.currentUser.id) {
              this.currentTab = 'cot';
            }
          }
        })
        .catch(e =>
          console.log('-- ERROR --', e)
        )
    },

    copyCategory() {
      axios.post(
        route('ajax/wishlist-category/copy'),
        {
          id: this.wishListCategory.id,
        }
      ).then((res) => {
        if (res.data?.success) {
          toast(
            i18n.global.t('wishlist.favorite_list_was_successfully_copied', { ListName: this.wishListCategory?.name }),
            'success',
            { duration: 2000 }
          );
          this.showConfirmCopyModal = false;
          this.getWishlistByCreator();
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },

    async addProductToCart(product) {
      try {
        await this.addToCart(this.wishListCategory.id, [ product ]);
      } catch (error) {
        console.error('error', error);
      }
    },
  },
};
</script>
