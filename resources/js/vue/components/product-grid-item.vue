<template>
  <div class="product-card" @click.stop="navigateToProductPage">
    <template v-if="product.authUser">
      <button class="btn-icon btn-favorite" :data-product-primary-id="product.primary_id">
        <img class="icon-favorite" :src="iconHeart" width="26" @click.stop="toggleFavotites" />
      </button>
      <button v-if="product.is_package" class="btn-icon btn-package">
        <i class="fas fa-box"></i>
      </button>
    </template>

    <div class="top">
      <img class="product-card__image" :src="product.image" />

      <div class="product-card__title">
        {{ product.name }}
      </div>

      <!---
      ----- for authUser
      ---->
      <template v-if="product.authUser">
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
      </template>
    </div>

    <!---
    ----- bottom for authUser
    ---->
    <div v-if="product.authUser" class="bottom">
      <template v-if="isAddToCartVisible">
        <div class="product-card__quantity">
          <quantity-control
            v-model="quantity"
            :step="quantityStep"
            :min-value="quantityStep"
            @click.stop
          />
        </div>

        <prime-button class="btn-add-to-cart primary-alt" @click.stop="addToCart">
          {{ $t('product.add_to_cart') }}
        </prime-button>
      </template>

      <template v-else>
        <prime-button class="btn-view-item primary-alt" @click.stop="navigateToProductPage">
          {{ $t('product.view_item') }}
        </prime-button>
      </template>
    </div>

    <!---
    ----- bottom for not authUser
    ---->
    <div v-else class="bottom not-auth">
      <prime-button
        class="btn-view-price primary-alt"
        data-micromodal-trigger="contact-with-company"
        :data-product-primary-id="product.primary_id"
        :data-article-number-id="product.article_number"
        @click.stop="viewPrice"
      >
        {{ $t('product.view_price') }}
      </prime-button>
    </div>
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
    zoom: {
      type: Number,
      default: 1,
    },
  })

  //
  // @@@ Data
  //
  const {
    quantityStep,
    quantity,
    
    isOldPriceVisible,
    isCloth,
    isSimpleClothProduct,
    isClothAvailableForAddingToCart,
    isAddToCartVisible,
    iconHeart,

    navigateToProductPage,
    addProductToCart

  } = userProductCard(props.product)

  //
  // @@@ Computed @@ (redefined in this component)
  //
  const isInFavorites = computed(() =>
    props.product.showFavorite && props.product.isFavorite
  )

  //
  // @@@ Methods
  //
  function toggleFavotites(e) {
    $(e.target).trigger('click', e)
  }

  function viewPrice(e) {
    $(window).trigger('view-price', {target: e.target})
  }

  function addToCart() {
    isClothAvailableForAddingToCart.value
      ? addProductToCart({...props.product,
        contact_id:   cot.user.id,
        contact_name: cot.user.name,
      })
      : addProductToCart()
  }
</script>

<style lang="scss" scoped>
/* @@@ @SCSS@ */
@import '~/styles';

$box-shadow: 1px 1px 12px rgba(76,102,113,.25);
$padding: 12px;

.product-card {
  box-shadow: $box-shadow;
  max-width: 358px;
  position: relative;
  cursor: pointer;
  scale: 1;
  transition: scale 0.2s;

  .btn-icon {
    background: transparent;
    border: none;
    position: absolute;
    width: 26px;
    height: 26px;
    padding: 0;
    z-index: 2;

    &.btn-favorite {
      top: 20px;
      right: 20px;
    }
    &.btn-package {
      top: 21px;
      right: 48px;
    }
  }

  .top {
    background: #fff;
    text-align: left;
    position: relative;
    padding: $padding;
    z-index: 1;
  }

  .bottom {
    background: #fff;
    text-align: center;
    width: 100%;
    margin-top: -$padding * 2;
    padding: 0 $padding $padding;

    @media (min-width: 992px) {
      box-shadow: $box-shadow;
      display: none;
      margin-top: -$padding;
      position: absolute;
      left: 0;
      top: 100%;
    }

    &:has(.btn-view-item) {
      margin-top: -$padding;
    }

    &.not-auth {
      margin-top: -8px;

      @media (min-width: 992px) {
        margin-top: 0;
      }
    }
  }

  &:hover {
    scale: v-bind(zoom);
    z-index: 1;

    .bottom {
      display: block;
    }
  }

  &__image {
    aspect-ratio: 5/4;
    object-fit: cover;
    width: 100%;
  }

  &__title {
    font-size: 1rem;
    font-weight: 600;
    line-height: 24px;
    height: 72px;
    margin-top: 16px;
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

  .btn-add-to-cart,
  .btn-view-item,
  .btn-view-price {
    width: 100%;
    margin-top: 8px;
  }
}
</style>
