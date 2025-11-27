<template>
  <div class="product-card" @click="navigateToProductPage">
    <img class="product-card__image" :src="product.image" />

    <div class="product-card__title">
      {{ product.name }}
    </div>

    <div v-if="isContactNameVisible" class="product-card__contact">
      {{ product.contact_name }}
    </div>

    <div v-if="product.quantity_per_package !== 1" class="product-card__units">
      <small>
        {{ product.quantity_per_package }}
        <template v-if="product.unit === 'fp'">
          {{ product.package_display }}
        </template>
        <template v-else>
          {{ product.unit_display }} / {{ product.package_display }}
        </template>
      </small>
    </div>

    <div class="product-card__price">
      <span v-if="isOldPriceVisible" class="old">
        {{ product.price_formatted }}
      </span>
      <span class="actual">
        {{ product.user_price }} kr/<small>{{ product.price_display }}</small>
      </span>
    </div>
  
    <div class="product-card__quantity">
      <quantity-control
        v-model="quantity"
        :step="quantityStep"
        :min-value="quantityStep"
        @click.stop
      />
    </div>

    <prime-button class="btn-add-to-cart primary-alt" @click.stop="addProductToCart()">
      {{ $t('product.add_to_cart') }}
    </prime-button>
  </div>
</template>

<script setup>
  // @@@ @js@
  import { ref, computed } from 'vue'
  import QuantityControl   from '~/components/ui/quantity-control'
  import userProductCard   from '~/composable/useProductCard'

  const props = defineProps({
    product: {
      type: Object,
      default: () => ({})
    },
  })
  
  const {
    quantityStep,
    quantity,
    isOldPriceVisible,
    isCloth,
    navigateToProductPage,
    addProductToCart
  } = userProductCard(props.product)

  const isContactNameVisible = computed(() => props.product.contact_id && isCloth.value)
</script>

<style lang="scss" scoped>
@import '~/styles';

.product-card {
  background: #fff;
  box-shadow: 1px 1px 12px rgba(76,102,113,.25);
  text-align: left;
  position: relative;
  z-index: 1;
  max-width: 358px;
  position: relative;
  padding: 12px;
  cursor: pointer;

  &__image {
    width: 100%;
  }

  &__title {
    font-size: 1rem;
    font-weight: 600;
    line-height: 1.5rem;
    margin-top: 16px;
  }

  &__contact {
    font-size: 0.875rem;
    color: #b5c2d2;
    line-height: 1.5rem;
  }

  &__units {
    @extend .flex-right;
    color: #333333;
  }

  &__price {
    @extend .flex-between;

    .old {
      color: #cedade;
      text-decoration: line-through;
    }

    .actual {
      font-weight: 600;
      color: #649e31;
    }
  }

  &__quantity {
    @extend .flex-center;
    margin-top: 24px;
  }

  .btn-add-to-cart {
    width: 100%;
    margin-top: 8px;
  }
}
</style>
