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
              v-model="localSearchText"
              :placeholder="$t('wishlist.column_name')"
              autocomplete="off"
            />
          </div>
          <div class="col-md-2 mb-3" v-if="isSeller">
            <div class="input-group">
              <v-select
                :options="users"
                id="userFilter"
                class="cot-select"
                :closeOnSelect="false"
                v-model="localUserFilter"
                multiple
                :placeholder="$t('wishlist.column_created_by')"
                value="user_id"
              >
                <template v-slot:no-options>{{ $t('common.empty') }}</template>
                <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: localUserFilter.find(o => o.user_id === option.user_id ) }"
                ></span>
                  <span>
                  {{ option.label }}
                </span>
                </template>
              </v-select>
            </div>
          </div>

          <div class="col-md-2 mb-3" v-else>
            <div class="input-group">
              <v-select
                :options="userTypeFilterList"
                id="userFilter"
                class="cot-select"
                :closeOnSelect="false"
                v-model="localUserTypeFilter"
                multiple
                :placeholder="$t('wishlist.column_created_by')"
              >
                <template v-slot:no-options>{{ $t('common.empty') }}</template>
                <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: localUserTypeFilter.find(o => o.value === option.value ) }"
                ></span>
                  <span>
                  {{ option.label }}
                </span>
                </template>
              </v-select>
            </div>
          </div>

          <div class="col-md-2 mb-3" v-if="isSeller && !isShared">
            <div class="input-group">
              <v-select
                class="flex cot-select"
                :placeholder="$t('wishlist.column_status')"
                :options="statusFilterList"
                v-model="localStatusFilter"
              />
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
  props: {
    open: {
      type: Boolean,
      default: true
    },
    users: {
      type: Array,
      default: () => []
    },
    userTypeFilterList: {
      type: Array,
      default: () => []
    },
    statusFilterList: {
      type: Array,
      default: () => []
    },
    isSeller: {
      type: Boolean,
      default: false
    },
    searchText: {
      type: String,
      default: ''
    },
    userFilter: {
      type: Array,
      default: () => []
    },
    userTypeFilter: {
      type: Array,
      default: () => []
    },
    statusFilter: {
      type: Array,
      default: () => []
    },
    isShared: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      localSearchText: this.searchText,
      localUserFilter: this.userFilter,
      localUserTypeFilter: this.userTypeFilter,
      localStatusFilter: this.statusFilter,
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
    changeOpen(state) {
      this.$emit('update:open', state);
    },
    applyFilters() {
      this.$emit('apply-filters', {
        searchText: this.localSearchText,
        userFilter: this.localUserFilter,
        userTypeFilter: this.localUserTypeFilter,
        statusFilter: this.localStatusFilter
      });
      this.changeOpen(false);
    },
  }
};
</script>
