<template>
  <div class="row-count-box">
    <label class="filter-label">
      {{ $t('wishlist.dropdown_rows') }}
    </label>

    <drop-down
      :items="[
        { id: 10, text: 10 },
        { id: 20, text: 20 },
        { id: 30, text: 30 },
        { id: 40, text: 40 },
        { id: 50, text: 50 },
      ]"
      :active="currentRow"
      :action="updateRow"
    />
  </div>
</template>

<script>
import DropDown from "./dropdown.vue";

export default {
  name: 'RowSelect',

  components: {
    DropDown,
  },

  props: {
    currentRow: {
      type: Number,
      required: true,
      default: 10,
    },
    updateRow: {
      type: Function,
      default: () => {},
    }
  },

  methods: {
  }
};
</script>
