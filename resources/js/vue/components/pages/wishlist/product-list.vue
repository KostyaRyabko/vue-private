<template>
  <div class="flex-row flex-wrap product-list">
    <ProductItem
      v-for="product in products"
      :key="product.id"
      :product="product"
      :isActionLoading="isActionLoading"
      @remove="$emit('remove', $event)"
      @addToCart="$emit('addToCart', $event)"
    />
  </div>
</template>

<script>
import ProductItem from './product-list-item.vue';

export default {
  components: {
    ProductItem,
  },
  props: {
    products: {
      type: Array,
      required: true,
    },
    isActionLoading: {
      type: Boolean,
      required: false,
      default: false,
    },
  },
};
</script>
