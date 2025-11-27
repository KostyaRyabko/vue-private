<template>
  <div ref="wishlistCategory" class="modal-mask" v-if="open !== undefined && open" @click="changeOpen(false)">
    <div :class="{'cot-sidebar-open': open}" class="cot-sidebar d-flex" @click.stop>
      <div v-if="loading" class="loading-overlay text-center d-flex justify-content-center align-items-center">
        <div class="lds-ellipsis dark d-flex justify-content-center align-items-center flex-row" v-bind="$attrs">
          <div></div>
          <div></div>
          <div></div>
          <div></div>
        </div>
      </div>
      <div class="cot-column-list-sidebar">
        <div class="cot-column-list-sidebar-head p-0">
          <div class="d-flex flex-row justify-content-between align-items-baseline">
            <p class="page-title">{{ $t('wishlist.add_to_favorite_lists') }}</p>
            <button class="cot-sidebar-close" @click="changeOpen(false)" />
          </div>
          <p class="page-description-sidebar">{{ $t('wishlist.add_to_favorite_lists_description') }}</p>
          <button v-if="!isSeller" class="cot-button transparent pl-0 mb-3" @click="handleAdd">
            {{ $t('wishlist.create_new_favorite_list') }}
            <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
          </button>
          <input
            type="text"
            class="cot-input search-input mb-3"
            name="name"
            v-model="searchText"
            @input="handleInput"
            :placeholder="$t('wishlist.search')"
            autocomplete="off"
          />
        </div>
        <div v-if="isSeller" class="cot-tabs">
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
        <label v-if="currentWishlists.length <= 0" class="cot-not-list">
          <img src="/assets/images/match-not-found.png" alt="">
          <span class="cot-not-list-text">{{ $t('wishlist.you_currently_have_no_favorite_lists') }}</span>
        </label>
        <div v-else class="cot-overflow-list-sidebar">
          <div
            v-for="list in currentWishlists"
            :key="list.id"
            @click="changeCheckedItem(list)"
            class="d-flex align-items-center"
            :class="{'cot-list-item-sidebar': true, 'cot-list-item-active-sidebar': list.checked}"
          >
            <input
              :id="'wishlistId-' + list.id"
              type="checkbox"
              class="cot-checkbox large-size"
              :data-id="list.id"
              data-company-id="company.id"
              :checked="list.checked"
              :disabled="!isSeller && list.user_type === 'seller'"
              @click.stop
            >
            <label :for="'wishlistId-' + list.id"></label>
            <span>{{ list.name }}</span>
          </div>
        </div>
      </div>
    </div>
    <CreateNewWishlist
      v-model="showModal"
      @click.stop
      :isShowSubtitle="isSeller"
      @ok="createNewWishlist"
      :header-text="$t('wishlist.create_new_favorite_list')"
    />
  </div>
</template>

<script>
import { debounce }      from "lodash";

import axios from "@js/common/axios";
import toast from "@js/components/toast";

import { useUserStore } from '~/store/user';
import CreateNewWishlist from "~/components/pages/wishlist/modals/create-new-wishlist.vue";

export default {
  emits: ['update:modelValue'],
  setup() {
    return {
      userStore: useUserStore()
    };
  },
  props: {
    modelValue: {
      type: Boolean,
      default: true
    }
  },
  components: {
    CreateNewWishlist
  },
  data() {
    return {
      open: false,
      showModal: false,
      loading: false,
      currentTab: 'my',

      productPrimaryId: null,
      wishListCategory: null,
      wishlists: [],
      myWishlists: [],
      cotWishlists: [],

      searchText: ''
    };
  },
  async mounted() {
    this.getWishlistByCreator();
    await this.userStore.getUser();
  },
  computed: {
    currentWishlists() {
      return this.currentTab === 'my' ? this.myWishlists : this.cotWishlists;
    },
    isSeller() {
      return this.userStore.currentUser && this.userStore.currentUser.role === 'seller';
    },
  },
  methods: {
    changeOpen(value) {
      this.open = value;
    },
    setProductId(productPrimaryId) {
      this.productPrimaryId = productPrimaryId;
      this.getWishlistByCreator();
    },
    handleAdd() {
      this.showModal = !this.showModal;
    },
    changeCurrentTab(currentTab) {
      this.currentTab = currentTab;
    },
    delayedQuery: debounce(function() {
      this.getWishlistByCreator();
    }, 400),
    handleInput() {
      if (this.searchText.length >= 3 || this.searchText.length === 0) {
        this.delayedQuery();
      }
    },
    changeCheckedItem(item) {
      if (!this.isSeller && item.user_type === 'seller') return false;

      const newCheckedState = !item.checked;
      const action = newCheckedState ? 'addProductToList' : 'deleteProductFromList';

      this[action](item.id).then(success => {
        if (success) {
          const listItem = this.currentWishlists.find(list => list.id === item.id);
          if (listItem) listItem.checked = newCheckedState;

          // change heart icon on product
          const productHeart = document.querySelector('[data-product-primary-id="' + this.productPrimaryId + '"] svg');
          if (productHeart) {
            let hasChecked = !!this.currentWishlists.filter(list => list.checked).length;
            if (this.isSeller) {
              hasChecked = !!this.myWishlists.filter(list => list.checked).length
                || !!this.cotWishlists.filter(list => list.checked).length;
            }
            productHeart.classList.toggle("is-active", hasChecked);
            
            $(window).trigger('favorite.toggle', {
              productPrimaryId: this.productPrimaryId,
              isFavorite: hasChecked
            })
          }
        }
      });
    },
    createNewWishlist(listName) {
      axios.post('/ajax/wishlist-category/create', {
          name: listName
        }
      ).then((res) => {
        if (res.data?.success) {
          this.showModal = false;
          this.myWishlists.unshift(res.data.wishlist);
          toast(this.$t('wishlist.favorite_list_was_successfully_created'), 'success', { duration: 2000 });
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      }).catch(error => {
        console.error('Error fetching wishlist categories:', error);
      });
    },
    getWishlistByCreator() {
      this.loading = true;
      axios.get('/ajax/wishlist-category/list-by-creator', {
          params: { // filter params
            product_id: this.productPrimaryId,
            search: this.searchText,
            limit: 10000
          }
        }
      ).then((res) => {
        if (res.data?.success) {
          this.loading = false;
          this.myWishlists = res.data.categories.my;
          this.cotWishlists = res.data.categories.cot;
        } else {
          this.loading = false;
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      }).catch(error => {
        this.loading = false;
        console.error('Error fetching wishlist categories:', error);
      });
    },
    addProductToList(id) {
      this.loading = true;
      return axios.post('/ajax/wishlist/add-product', {
        product_primary_id: this.productPrimaryId,
        wishlist_category_id: id
      }).then((res) => {
        this.loading = false;
        return res.data?.success || false;
      }).catch(error => {
        this.loading = false;
        console.error('Error adding product to list:', error);
        return false;
      });
    },
    deleteProductFromList(id) {
      this.loading = true;
      return axios.post('/ajax/wishlist/delete-product', {
        product_primary_id: this.productPrimaryId,
        wishlist_category_id: id
      }).then((res) => {
        this.loading = false;
        return res.data?.success || false;
      }).catch(error => {
        this.loading = false;
        console.error('Error deleting product from list:', error);
        return false;
      });
    }
  }
};
</script>
