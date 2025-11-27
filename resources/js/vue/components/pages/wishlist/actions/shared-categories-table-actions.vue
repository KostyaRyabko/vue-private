<template>
  <action-menu :items="getActionItems()" />
</template>

<script>

import ActionMenu   from '~/components/ui/action-menu'
export default {
  name: 'SharedCategoryTableActions',

  components: {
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
    };
  },

  methods: {
    openSettings() {
      this.$router.push({name: 'wishlistSetting', params: {id:  this.category.id}})
    },

    navigateToCart() {
      this.$router.push({name: 'wishlistCart', params: {id:  this.category.id}})
    },

    getActionItems() {
      return [
        {
          label: this.$t('wishlist.actions_add_to_cart'),
          icon: '/assets/images/heroicons/outline/shopping-cart.svg',
          command: () => this.navigateToCart(),
        },
        {
          label: this.$t('wishlist.actions_settings'),
          icon: '/assets/images/heroicons/outline/cog-8-tooth.svg',
          command: () => this.openSettings(),
        },
      ]
    },
  },
};
</script>
