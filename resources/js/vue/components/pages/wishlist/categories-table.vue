<template>
    <table class="tablesorter tablesorter-cot" style="overflow: auto">
      <thead>
      <tr>
        <th data-sorter="false">{{ $t('wishlist.column_name') }}</th>
        <th data-sorter="false">{{ $t('wishlist.column_created_by') }}</th>
        <th data-sorter="false" v-if="currentUser && currentUser.role === 'seller'">{{ $t('wishlist.column_status') }}</th>
        <th data-sorter="false" style="text-align: center">{{ $t('wishlist.actions') }}</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(category, index) in categories">
        <td class="text-break custom-column text-nowrap">
          <router-link :to="{ name: 'wishlistDetails', params: {id: category.id }}">
            <img src="/assets/images/heroicons/outline/arrow-top-right-on-square.svg" class="heroicon" alt="">
            {{ category.name }}
          </router-link>
        </td>
        <td>
          <span class="cot-label-mobile">{{ getUserName(category.user_id) }}</span>
        </td>
        <td
          :class="{'published-public': category.published, 'published-draft': !category.published}"
          v-if="currentUser && currentUser.role === 'seller'"
        >
          {{ getStatus(category.published) }}
        </td>
        <td class="text-center" style="position: relative">
          <seller-actions
            v-if="currentUser && currentUser.role === 'seller'"
            :category="category"
            :isLastLine="index >= categories.length - 3 && categories.length > 5"
            :updateAction="updateAction"
          />
          <user-actions
            v-else
            :category="category"
            :isLastLine="index >= categories.length - 3 && categories.length > 5"
            :updateAction="updateAction"
          />
        </td>
      </tr>
      </tbody>
    </table>
</template>

<script>
import route   from "@js/common/route";
import i18n    from "@js/lang/i18n-vue";
import SellerActions from './actions/categories-table-seller-actions.vue';
import UserActions from './actions/categories-table-user-actions.vue';

export default {
  name: 'CategoriesTable',
  props: {
    categories: {
      type: Array,
      required: true,
    },
    users: {
      type: Array,
      required: false,
      default: [],
    },
    currentUser: {
      type: Object,
      required: false,
      default: null,
    },
    updateTable: {
      type: Boolean,
      required: false,
      default: false,
    },
    updateAction: {
      type: Function,
      required: false,
      default: () => {},
    },
  },

  components: {
    SellerActions,
    UserActions,
  },

  methods: {
    route,

    getUserName(userId) {
      if (this.users) {
        const userData = this.users.find(user => user.user_id === userId);

        if (userData) return userData.label;
      }

      return '-';
    },

    getStatus(published) {
      if (published) {
        return i18n.global.t('wishlist.status_public');
      }

      return i18n.global.t('wishlist.status_draft');
    },
  },
};
</script>
