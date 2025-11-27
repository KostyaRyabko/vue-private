<template>
  <div class="product-item flex-column">
    <button
      type="button"
      class="button is-transparent is-icon-small heart"
      @click.stop="removeProduct"
    >
      <svg class="is-active" data-product-primary-id="{{ product.primary_id }}" xmlns="http://www.w3.org/2000/svg"
           viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
        <path
          d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
      </svg>
    </button>
    <a class="product-item-main flex-column" :href="route('produkt/' + product.slug || product.id)">
      <div class="product-item-preview">
        <img
          :src="product.image || '/assets/images/default-product-img.png'"
          :alt="product.name"
          loading="lazy"
        >
      </div>
      <div class="product-item-name w-100">{{ product.name }}</div>
      <div class="product-item-unit w-100" v-if="product.quantity_per_package !== 1">
        <div class="text-sm-right text-color-base-strong w-100">
          <small>
            {{ product.quantity_per_package }} {{ product.unit }}
          </small>
        </div>
      </div>
    </a>
    <div class="product-item-prices d-flex align-items-center justify-content-between w-100">
      <div class="product-item-old-price">
        <span class="price-in-product-item-old">{{ product.price_format }} kr</span>
      </div>
      <div class="product-item-actual-price price-in-product-item-new">
        <strong class="text-color-success">{{ product.user_price_format }} kr</strong>
      </div>
    </div>
    <div class="product-item-bottom-buttons">
      <div class="d-flex align-items-center justify-content-center">
        <button
          type="button"
          class="sub button-default p-0"
          v-on:click="modifyCount(product, -1)"
        >
          <img src="/assets/images/heroicons/outline/minus.svg" alt="" class="heroicon">
        </button>
        <input
          class="form-input-default qty-input mx-1"
          type="number"
          :min="product.sell_as_locked ? product.quantity_per_package : 1"
          name="quantity"
          v-model="product.quantity"
          :data-step="product.sell_as ? 1 : product.quantity_per_package"
          :readonly="!!(product.sell_as_locked)"
          @change="modifyCount(product,0)"
        />
        <button
          type="button"
          class="add button-default p-0"
          v-on:click="modifyCount(product, 1)"
        >
          <img src="/assets/images/heroicons/outline/plus.svg" alt="" class="heroicon">
        </button>
      </div>
      <button
        class="cot-button px-0 mt-2"
        v-on:click="addToCart"
        :disabled="isActionLoading"
      >
        <i class="fal fa-cart-plus d-lg-none mr-2"></i>
        <span class="d-none d-lg-inline">{{ $t('wishlist.actions_add_to_cart') }}</span>
        <strong class="d-lg-none price-in-product-item-new">
          {{ product.user_price_format }} kr
        </strong>
      </button>
    </div>
  </div>
</template>

<script>
import route from "@js/common/route";

export default {
  props: {
    product: {
      type: Object,
      required: true
    },
    isActionLoading: {
      type: Boolean,
      required: false,
      default: false,
    },
  },

  methods: {
    route,

    modifyCount(product, factor) {
      let step = product.sell_as ? 1 : product.quantity_per_package;

      product.quantity = Math.floor(Number(product.quantity));

      product.quantity += factor * step;
      if (product.quantity < step) {
        product.quantity = step;
      }
    },

    removeProduct() {
      this.$emit('remove', this.product);
    },

    addToCart() {
      console.log(this.isActionLoading);
      this.$emit('addToCart', this.product);
    },
  },
};
</script>

<style scoped>
.product-item {
  .product-item-preview {
    height: 150px;
    width: 100%;
  }

  .cot-button {
    width: 100%;
  }
}
</style>
