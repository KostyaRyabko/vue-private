<template>
  <div
    class="modal-mask"
    v-if="open"
    @click="changeOpen(false)"
  >
    <div
      :class="{'cot-sidebar-filter-open': open}"
      class="cot-filter-sidebar d-flex flex-column justify-content-between"
      @click.stop
    >
      <div class="cot-column-list">
        <div class="cot-column-list-head">
          <div class="d-flex flex-row justify-content-between align-items-baseline">
            <p class="page-title">{{ !isArchive ? $t("wishlist.list_name_favorites") : $t('wishlist.list_name_archived') }}</p>
            <button class="cot-sidebar-close" @click="changeOpen(false)" />
          </div>
          <input
            type="text"
            class="cot-input search-input mb-3"
            name="name"
            v-model="localSearchListText"
            @input="handleInputCategory"
            :placeholder="$t('wishlist.search')"
            autocomplete="off"
          />
        </div>
        <div v-if="!isArchive" class="cot-tabs">
          <div
            @click="changeCurrentTab('my')"
            :class="{'cot-tabs-item-active': localTab === 'my', 'cot-tabs-item': localTab !== 'my'}">
            {{ $t('wishlist.created_by_me') }}
          </div>
          <div
            @click="changeCurrentTab('cot')"
            :class="{'cot-tabs-item-active': localTab === 'cot', 'cot-tabs-item': localTab !== 'cot'}">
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
            'cot-list-item-active': localSelectedList?.id === list.id,
            // 'cot-list-item-active': localSelectedList?.id === list.id || wishListCategory?.id === list.id,
            'draft-icon': !list.published && isSeller
          }"
          >
            {{ list.name }}
          </div>
        </div>
        <div class="d-flex flex-column mt-3">
          <button class="cot-button mb-2" @click="applyChanges">{{ $t('wishlist.filters_apply') }}</button>
          <button class="cot-button gray" @click="changeOpen(false)">{{ $t('wishlist.cancel_button') }}</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { useUserStore } from '~/store/user';

export default {
  props: {
    open: {
      type: Boolean,
      default: false
    },
    isArchive: {
      type: Boolean,
      default: false
    },
    currentTab: {
      type: String,
      default: 'my'
    },
    searchText: {
      type: String,
      default: ''
    },
    currentWishlists: Array,
    wishListCategory: Object,
    isSeller: Boolean
  },

  data() {
    return {
      localTab: this.currentTab,
      localSearchListText: this.searchText,
      localSelectedList: this.wishListCategory
    };
  },

  watch: {
    wishListCategory() {
      this.localSelectedList = this.wishListCategory;
    },
    open(val) {
      if (!val) {
        this.$emit('update:open', false);
      }
    }
  },

  methods: {
    changeOpen(state) {
      this.$emit('update:open', state);
    },
    handleInputCategory(event) {
      this.$emit('update:updateSearch', event.target.value);
    },
    changeCurrentTab(tab) {
      this.localTab = tab;
      this.$emit('update:changeTab', tab);
    },
    selectList(list) {
      this.localSelectedList = list;
    },
    applyChanges() {
      this.$emit('apply', {
        selectedList: this.localSelectedList,
        currentTab: this.localTab,
        searchListText: this.localSearchListText
      });
      this.changeOpen(false);
    }
  }
};
</script>
