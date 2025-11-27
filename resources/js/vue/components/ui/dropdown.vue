<template>
  <div
    class="cot-vue-dropdown-box"
    tabindex="0"
    @blur="open = false"
    :class="{ active: open }"
  >
    <div class="cot-dropdown-heading" v-on:click="open = !open">{{ getActiveText() }}</div>
    <div class="cot-dropdown-list">
      <div v-for="item in items" class="item">
        <span
          v-on:click="action(item.id); open = false;"
          :class="{ active: active === item.id }"
        >{{ item.text }}</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'DropDown',

  props: {
    active: {
      required: false,
    },
    placeholder: {
      type: String,
    },
    items: {
      type: Array,
      required: true,
      default: [],
    },
    action: {
      type: Function,
      default: () => {},
    }
  },

  data() {
    return {
      open: false,
    }
  },

  methods: {
    getActiveText() {
      if (this.active) {
        return this.items.find((item) => item.id === this.active).text;
      }

      return this.placeholder;
    }
  }
};
</script>
