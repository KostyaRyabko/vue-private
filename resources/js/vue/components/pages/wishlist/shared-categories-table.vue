<template>
  <table class="tablesorter tablesorter-cot" style="overflow: auto">
    <thead>
      <tr>
        <th data-sorter="false">{{ $t('wishlist.column_name') }}</th>
        <th data-sorter="false">{{ $t('wishlist.column_created_by') }}</th>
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
        <td>{{ getUserName(category.user_id) }}</td>
        <td class="text-center" style="position: relative">
          <actions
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
import Actions from "./actions/shared-categories-table-actions";

export default {
  name: 'SharedCategoriesTable',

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
  },

  methods: {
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
