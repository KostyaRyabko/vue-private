<template>
  <table class="tablesorter tablesorter-cot" style="overflow: auto">
    <thead>
    <tr>
      <th data-sorter="false">{{ $t('wishlist.column_name') }}</th>
      <th data-sorter="false">
        <template v-if="currentUser && currentUser.role === 'seller'">
          {{ $t('wishlist.column_created_by') }}
        </template>
      </th>
      <th data-sorter="false" style="text-align: center">{{ $t('wishlist.actions') }}</th>
    </tr>
    </thead>
    <tbody>
    <tr v-for="category in categories">
      <td class="text-break custom-column text-nowrap">
        <router-link :to="{ name: 'wishlistDetails', params: {id: category.id }, query: { type: 'archive' }}">
          <span class="cot-label-mobile">
            <img src="/assets/images/heroicons/outline/arrow-top-right-on-square.svg" class="heroicon" alt="">
            {{ category.name }}
          </span>
        </router-link>
      </td>
      <td>
        <template v-if="currentUser && currentUser.role === 'seller'">
          <span class="cot-label-mobile">{{ getUserName(category.user_id) }}</span>
        </template>
      </td>
      <td class="text-center" style="position: relative">
        <actions
          :category="category"
          :updateAction="updateAction"
        />
      </td>
    </tr>
    </tbody>
  </table>
</template>

<script>
import route   from "@js/common/route";

import Actions from "./actions/archived-categories-table-actions.vue";

export default {
  name: 'ArchivedCategoriesTable',

  components: {
    Actions,
  },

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
    updateAction: {
      type: Function,
      required: false,
      default: () => {},
    },
    currentUser: {
      type: Object,
      required: false,
      default: null,
    }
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
  },
};
</script>
