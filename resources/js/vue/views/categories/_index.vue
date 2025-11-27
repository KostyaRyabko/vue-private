<template>
  <div class="product-grid grid-vue row no-gutters">
    <div class="col-md-6 col-lg-4 col-xl-3" v-for="product in products" :key="product.id">
      <product-card class="product-card-item" :product="product" :zoom="1.05" />
    </div>
  </div>
</template>

<script>
import ProductCard from '~/components/product-grid-item'

export default {
  name: 'Categories',

  components: {
    ProductCard,
  },

  data: () => ({
    products: [],
  }),

  created() {
    $(window).on('product.grid', (e, data) => {
      this.products = data.products
    })

    $(window).on('favorite.toggle', (e, data) => {
      this.products.forEach(el => {
        if (el.primary_id === data.productPrimaryId) {
          el.isFavorite = data.isFavorite
        }
      })
    })

    this.$watch('showLegacyCategoryGrid', (val) => {
      $('#products')
        .toggleClass('d-none', !val)
        .toggleClass('mb-5', val)
    })
  },

  computed: {
    showLegacyCategoryGrid() {
      return cot.config.SHOW_LEGACY_CATEGORY_GRID
    },
  }
}
</script>

<style lang="scss" scoped>
.product-grid {
  .product-card-item {
    margin: 2px;
  }
}
</style>
