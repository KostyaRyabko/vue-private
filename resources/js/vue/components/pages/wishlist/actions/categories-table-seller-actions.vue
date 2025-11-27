<template>
  <div
    class="d-inline-block"
    tabindex="0"
    v-on:blur="open = false"
  >
    <action-menu :items="getActionItems()" />
  </div>

  <ConfirmPopup
    v-model="showConfirmArchiveModal"
    :header-text="$t('wishlist.popup_archive_title')"
    :body-text="$t('wishlist.popup_archive_text', { ListName: category.name })"
    @ok="archiveCategory"
    :okButtonText="$t('wishlist.archive_button')"
  />
</template>

<script>
import axios   from '@js/common/axios';
import toast   from '@js/components/toast';
import i18n    from '@js/lang/i18n-vue';

import ConfirmPopup from '~/components/common/elements/ConfirmPopup.vue';
import ActionMenu   from '~/components/ui/action-menu'

export default {
  name: 'CategoryTableActions',

  components: {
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
      open: false,
      showConfirmArchiveModal: false,
    };
  },

  methods: {
    openSettings() {
      this.$router.push({name: 'wishlistSetting', params: {id:  this.category.id}})
    },

    navigateToCart() {
      this.$router.push({name: 'wishlistCart', params: {id:  this.category.id}})
    },

    publishCategory() {
      axios.post(
        '/ajax/wishlist-category/publish',
        {
          id: this.category.id,
        }
      ).then((res) => {
        if (res.data?.success) {
          toast('Success', 'success', { duration: 2000 });
          this.updateAction();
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
    getActionItems() {
      return [
        !this.category.published ? {
          label: this.$t('wishlist.actions_publish'),
          icon: '/assets/images/heroicons/outline/paper-airplane.svg',
          command: () => this.publishCategory(),
        } : null,
        this.category.published ? {
          label: this.$t('wishlist.actions_add_to_cart'),
          icon: '/assets/images/heroicons/outline/shopping-cart.svg',
          command: () => this.navigateToCart(),
        } : null,
        {
          label: this.$t('wishlist.actions_settings'),
          icon: '/assets/images/heroicons/outline/cog-8-tooth.svg',
          command: () => this.openSettings(),
        },
        {
          label: this.$t('wishlist.action_archive'),
          icon: '/assets/images/heroicons/outline/archive-box-arrow-down.svg',
          command: () => this.showConfirmArchiveModal = true,
        },
      ].filter(item => item !== null);
    },
  },
};
</script>
