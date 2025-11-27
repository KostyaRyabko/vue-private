<template>
  <div
    class="modal-mask"
    v-if="open !== undefined && open"
    @click="changeOpen(false)"
  >
    <div
      :class="{'cot-sidebar-filter-open': open}"
      class="cot-filter-sidebar d-flex flex-column justify-content-between"
      @click.stop
    >
      <div class="d-flex flex-column">
        <div class="d-flex flex-row justify-content-between align-items-baseline">
          <p class="page-title">{{ $t('wishlist.filters') }}</p>
          <button class="cot-sidebar-close" @click="changeOpen(false)" />
        </div>
        <div class="row mb-2 d-none d-flex">
          <div class="col-md-2 mb-3">
            <input
              type="text"
              class="cot-input search-input"
              name="name"
              :value="localSearchText"
              @input="event => localSearchText = event.target.value"
              :placeholder="$t('wishlist.column_name')"
              autocomplete="off"
            />
          </div>

          <div class="col-md-2 mb-3">
            <div class="input-group" v-if="isSeller">
              <v-select
                :options="filterUserList"
                id="userFilter"
                class="cot-select"
                :closeOnSelect="false"
                :value="localUserFilter"
                @input="value => localUserFilter = value"
                multiple
                :placeholder="$t('wishlist.column_created_by')"
                value="user_id"
              >
                <template v-slot:no-options>{{ $t('common.empty') }}</template>
                <template #option="option">
                      <span
                        class="cot-checkbox"
                        :class="{ checked: userFilter.find(o => o.user_id === option.user_id ) }"
                      ></span>
                  <span>
                        {{ option.label }}
                      </span>
                </template>
              </v-select>
            </div>
          </div>
        </div>
      </div>
      <div class="d-flex flex-column">
        <button class="cot-button mb-2" @click="applyFilters">{{ $t('wishlist.filters_apply') }}</button>
        <button class="cot-button gray" @click="changeOpen(false)">{{ $t('wishlist.cancel_button') }}</button>
      </div>
    </div>
  </div>
</template>


<script>
import { useUserStore } from '~/store/user';

export default {
  setup() {
    return {
      userStore: useUserStore()
    };
  },

  data() {
    return {
      localUserFilter: this.userFilter,
      localSearchText: ""
    }
  },

  props: {
    open: {
      type: Boolean,
      default: true
    },
    filterUserList: {
      type: Array,
      default: () => []
    },
    userFilter: {
      type: Array,
      default: () => []
    },
    isSeller: {
      type: Boolean,
      default: false
    }
  },

  watch: {
    open(val) {
      if (!val) {
        this.$emit('update:open', false);
      }
    }
  },

  methods: {
    onUserFilterChange(value) {
      this.localUserFilter = value;
      this.$emit('update:userFilter', value);
    },
    changeOpen(state) {
      this.$emit('update:open', state);
    },
    applyFilters() {
      this.$emit('apply-filters', {
        userFilter: this.localUserFilter,
        searchText: this.localSearchText
      });
      this.changeOpen(false);
    }
  }
};
</script>
