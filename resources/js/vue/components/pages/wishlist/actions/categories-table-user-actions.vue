<template>
  <div
    class="dropdown-actions d-inline-block d-md-none"
    tabindex="0"
    v-on:blur="open = false"
  >
    <div
      class="list-action-button"
      v-on:click="open = !open"
    >
      <img
        src="/assets/images/heroicons/outline/ellipsis-vertical.svg"
        alt=""
      />
    </div>

    <action-menu :items="getActionItems()" />
  </div>

  <div
    class="text-center d-none d-md-block"
    v-if="category.user_type === 'seller'"
  >
    <span
      v-if="category?.published"
      class="tooltip d-inline-block cursor-pointer mr-2"
      v-on:click="navigateToCart"
    >
      <img src="/assets/images/heroicons/outline/shopping-cart.svg" class="heroicon" alt="">
      <span class="tooltiptext">{{ $t('wishlist.actions_add_to_cart') }}</span>
    </span>

    <span
      class="tooltip d-inline-block cursor-pointer"
      v-on:click="showConfirmCopyModal = true"
    >
      <img src="/assets/images/heroicons/outline/document-duplicate.svg" class="heroicon" alt="">
      <span class="tooltiptext">{{ $t('wishlist.actions_copy') }}</span>
    </span>
  </div>
  <div v-else class="text-center d-none d-md-block">
    <span
      v-if="category?.hasProducts"
      class="tooltip d-inline-block cursor-pointer mr-2"
      v-on:click="navigateToCart"
    >
      <img src="/assets/images/heroicons/outline/shopping-cart.svg" class="heroicon" alt="">
      <span class="tooltiptext">{{ $t('wishlist.actions_add_to_cart') }}</span>
    </span>

    <span
      class="tooltip d-inline-block cursor-pointer mr-2"
      v-on:click="showEditModal = true"
    >
      <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon" alt="">
      <span class="tooltiptext">{{ $t('wishlist.actions_edit') }}</span>
    </span>

    <span
      class="tooltip d-md-inline-block cursor-pointer"
      v-on:click="showConfirmArchiveModal = true"
    >
      <img src="/assets/images/heroicons/outline/archive-box-arrow-down.svg" class="heroicon" alt="">
      <span class="tooltiptext" style="right: 50%; left: unset">{{ $t('wishlist.action_archive') }}</span>
    </span>
  </div>

  <ConfirmPopup
    v-model="showConfirmCopyModal"
    :header-text="$t('wishlist.popup_copy_title')"
    :body-text="$t('wishlist.popup_copy_text', { ListName: category.name })"
    @ok="copyCategory"
    :okButtonText="$t('wishlist.copy_button')"
  />

  <ConfirmPopup
    v-model="showConfirmArchiveModal"
    :header-text="$t('wishlist.popup_archive_title')"
    :body-text="$t('wishlist.popup_archive_text', { ListName: category.name })"
    @ok="archiveCategory"
    :okButtonText="$t('wishlist.archive_button')"
  />

  <CreateNewWishlist
    v-model="showEditModal"
    @ok="editCategory"
    :defaultValue="category.name"
    :header-text="$t('wishlist.edit_favorite_lists')"
    :okButtonText="$t('wishlist.save_button')"
  />
</template>

<script>
import route   from '@js/common/route';
import axios   from '@js/common/axios';
import toast   from '@js/components/toast';
import i18n    from '@js/lang/i18n-vue';

import ConfirmPopup      from '~/components/common/elements/ConfirmPopup.vue';
import CreateNewWishlist from "~/components/pages/wishlist/modals/create-new-wishlist.vue";
import ActionMenu   from '~/components/ui/action-menu'

export default {
  name: 'UserCategoryTableActions',

  components: {
    CreateNewWishlist,
    ConfirmPopup,
    ActionMenu
  },

  props: {
    category: {
      type: Object,
      required: true,
    },
    updateAction: {
      type: Function,
      required: false,
      default: () => {},
    },
    isLastLine: {
      type: Boolean,
      required: false,
      default: false,
    },
  },

  data() {
    return {
      showConfirmCopyModal: false,
      showConfirmArchiveModal: false,
      showEditModal: false,
      open: false,
    };
  },

  methods: {
    navigateToCart() {
      this.$router.push({name: 'wishlistCart', params: {id:  this.category.id}})
    },

    copyCategory() {
      axios.post(
        route('ajax/wishlist-category/copy'),
        {
          id: this.category.id,
        }
      ).then((res) => {
        if (res.data?.success) {
          toast(
            i18n.global.t('wishlist.favorite_list_was_successfully_copied', { ListName: this.category.name }),
            'success',
            { duration: 2000 }
          );
          this.updateAction();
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
          id: this.category.id,
        }
      ).then((res) => {
        if (res.data?.success) {
          toast(
            i18n.global.t('wishlist.favorite_list_was_successfully_archived', { ListName: this.category.name }),
            'success',
            { duration: 2000 }
          );
          this.updateAction();
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },

    editCategory(name) {
      axios.post(
        '/ajax/wishlist-category/update',
        {
          id: this.category.id,
          name: name,
        }
      ).then((res) => {
        this.showEditModal = false;
        if (res.data?.success) {
          this.updateAction();
          toast(i18n.global.t('wishlist.favorite_list_was_successfully_updated'), 'success', { duration: 2000 });
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },
    getActionItems() {
      const canAddToCart = this.category.published && (this.category.user_type === 'seller' || this.category.hasProducts);
      const isSeller = this.category.user_type === 'seller';

      return [
        canAddToCart ? {
          label: this.$t('wishlist.actions_add_to_cart'),
          icon: '/assets/images/heroicons/outline/shopping-cart.svg',
          command: () => this.navigateToCart(),
        } : null,
        isSeller ? {
          label: this.$t('wishlist.actions_copy'),
          icon: '/assets/images/heroicons/outline/document-duplicate.svg',
          command: () => this.showConfirmCopyModal = true,
        } : null,
        !isSeller ? {
          label: this.$t('wishlist.actions_edit'),
          icon: '/assets/images/heroicons/outline/pencil-square.svg',
          command: () => this.showEditModal = true,
        } : null,
        !isSeller ? {
          label: this.$t('customer.objects.archive'),
          icon: '/assets/images/heroicons/outline/archive-box-arrow-down.svg',
          command: () => this.showConfirmArchiveModal = true,
        } : null,
      ].filter(item => item !== null);
    }

  },
};
</script>
