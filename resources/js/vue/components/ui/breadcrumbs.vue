<template>
  <div class="cot-breadcrumbs mb-3 wrapper d-flex flex-wrap">
    <div v-for="(item, index) in links" :key="index" class="text-nowrap">
      <div class="text-nowrap">
        <router-link :to="item.link">
          {{ item.name }}
          <span class="cot-breadcrumbs-divider">/</span>
        </router-link>
      </div>
    </div>
    <div class="cot-breadcrumbs-current text-nowrap">
      {{ current }}
    </div>
  </div>
</template>

<script>
export default {
  name: 'Breadcrumbs',

  props: {
    links: {
      type: Array,
      required: true,
      default: () => []
    },
    current: {
      type: String,
      required: true,
    },
  }
};
</script>
