﻿﻿﻿﻿﻿<template>
  <div class="box">
    <div class="row">
      <div class="col-12 d-flex flex-column align-items-start flex-md-row justify-content-md-between align-items-md-start">
        <!-- @@@ Product title @@ -->
        <h1 class="product-title m-0">
          {{ product.name }}
        </h1>

        <!-- @@@ Heart icon @@ -->
        <div v-if="isHeartIconVisible && !isProductEmpty && !isBuyer" class="product-item-buttons">
          <button type="button" class="button is-transparent heart p-2" :data-product-primary-id="product.primary_id">
            <svg :class="{'is-active': isFavorite}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
              <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
            </svg>
          </button>
        </div>
      </div>

      <div class="spacer" />

      <!-- @@@ Images @@ -->
      <div class="col-md-4 col-lg-5">
        <div ref="fotorama" class="fotorama" data-nav="thumbs" data-width="100%" data-auto="false"></div>
      </div>

      <!-- @@@ Right side @@ -->
      <div v-if="!isProductEmpty" class="col-md-8 col-lg-7">

        <!-- @@@ Article number @@ -->
        <div class="mt-3 mt-md-1">
          <span class="text-color-secondary-60">Art. no: </span>
          <strong>{{ product.article_number }}</strong>
        </div>

        <!-- @@@ Description @@ --->
        <product-description class="mt-3 mt-md-4" :description="product.description">
          <template #description-title>
            {{ $t('product.description') }}:
          </template>

          <template v-if="!product.description" #empty-description>
            {{ product.empty_description }}
          </template>
        </product-description>

        <template v-if="isUserAuthorized">
          <!-- @@@ Discount @@ -->
          <product-price-discount v-if="product.discount" class="mt-4">
            <template #price>
              {{ product.package_price || product.price }} kr
            </template>

            <template #discount>
              -{{ product.discount }}%
            </template>
          </product-price-discount>

          <!-- @@@ Price @@ -->
          <product-final-price>
            <template #price>
              {{ finalPrice }}
            </template>

            <template #units>
              &nbsp; kr/{{ product.priceDisplayTranslated }}
            </template>

            <template v-if="isTool" #tooltip>
              kr/{{ product.priceDisplayTranslatedFull }}
            </template>
          </product-final-price>

          <!-- @@@ @Product@ -->
          <template v-if="!isCloth">
            <div class="mt-4 controls">
              <!-- @@@ Quantity Control @@ -->
              <quantity-control
                v-model="productStore.productQuantity"
                :step="quantityStep"
                :min-value="quantityStep"
                :is-locked="isQuantityLocked"
              />
              
              <!-- In stock mobile -->
              <div v-if="isSeller && product.stockOnLager > 0" class="in-stock in-stock__mobile">
                {{ $t('product.stock') }} {{ product.stockOnLager }} pc
              </div>

              <!-- @@@ Submit button @@ -->
              <prime-button
                type="button"
                class="btn-add-to-cart primary-alt"
                :disabled="!isSubmitEnabled"
                @click="addToCart"
              >
                {{ $t('product.add_to_cart') }}
              </prime-button>
            </div>

            <!-- In stock -->
            <div v-if="product.stockOnLager > 0" class="mt-2">
              {{ $t('product.stock') }} {{ product.stockOnLager }} pc
            </div>
  
            <product-description class="description-mobile" :description="product.description">
              <template #description-title>
                {{ $t('product.description') }}:
              </template>

              <template v-if="!product.description" #empty-description>
                {{ product.empty_description }}
              </template>
            </product-description>
          </template>
        </template>

        <div v-if="!isUserAuthorized" class="product-item-bottom-buttons-product-cart">
          <input type="hidden" name="product_id" :value="product.primary_id">
          <input type="hidden" name="article_number" :value="product.article_number">
          <button
            class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2"
            style="width: 100%"
            :data-product-primary-id="product.primary_id"
            :data-article-number-id="product.article_number"
            @click="showContactWithCompanyDialog"
          >
            {{ $t('product.view_price') }}
          </button>
        </div>
      </div>

      <!-- @@@ @Cloth product@ -->
      <div v-if="isCloth && isUserAuthorized" class="box box-cloth">
        <div class="cloth-selector">
          <div class="radio">
            <prime-radio
              v-model="productStore.clothSelector"
              inputId="cloth-company"
              value="ClothCompany"
              :disabled="isBuyer"
            />
            <label for="cloth-company" class="ml-2">{{ $t('product.for_company') }}</label>
          </div>

          <div class="radio">
            <prime-radio
              v-model="productStore.clothSelector"
              inputId="cloth-employee"
              value="ClothEmployee"
            />
            <label for="cloth-employee" class="ml-2">{{ $t('product.for_employee') }}</label>
          </div>
        </div>

        <div class="cloth-content">
          <keep-alive>
            <component :is="clothSelector" />
          </keep-alive>
        </div>

        <div class="mt-4 controls">
          <!-- @@@ Quantity Control @@ -->
          <quantity-control
            v-if="!isClothEmployee"
            v-model="productStore.productQuantity"
            :step="quantityStep"
            :min-value="quantityStep"
            :is-locked="isQuantityLocked"
          />
          
          <!-- In stock mobile -->
          <div v-if="isSeller && product.stockOnLager" class="in-stock in-stock__mobile">
            {{ $t('product.stock') }} {{ product.stockOnLager }} pc
          </div>

          <!-- @@@ Submit button @@ -->
          <prime-button
            type="button"
            class="btn-add-to-cart primary-alt"
            :disabled="!isSubmitEnabled"
            @click="addToCart"
          >
            {{ $t('product.add_to_cart') }}
          </prime-button>
        </div>

        <!-- In stock -->
        <div v-if="product.stockOnLager" class="mt-2">
          {{ $t('product.stock') }} {{ product.stockOnLager }} pc
        </div>

        <product-description class="description-mobile" :description="product.description">
          <template #description-title>
            {{ $t('product.description') }}:
          </template>

          <template v-if="!product.description" #empty-description>
            {{ product.empty_description }}
          </template>
        </product-description>
      </div>
    </div>
  </div>

  <product-params v-if="params?.length" />
  <product-files  v-if="files?.length" />

  <teleport to="body">
    <spinner v-model="isLoading.value" />
  </teleport>
</template>

<script>
// @@@ @js@
import i18n  from "@js/lang/i18n-vue"

import axios, { isLoading }    from '@js/common/axios'

import { mapState }    from 'pinia'
import PrimeRadio      from 'primevue/radiobutton'
import PrimeDropdown   from 'primevue/dropdown'
import PrimeButton     from 'primevue/button'
import Spinner         from '~/components/ui/modal/spinner'
import QuantityControl from '~/components/ui/quantity-control'
import ClothCompany    from '~/components/pages/product/product-cloth-company'
import ClothEmployee   from '~/components/pages/product/product-cloth-employee'
import productParams   from '~/components/pages/product/product-params'
import productFiles    from '~/components/pages/product/product-files'
import useProductStore from '~/store/product'

import {
  ProductDescription,
  ProductPriceDiscount,
  ProductFinalPrice
} from '~/components/pages/product/product-bases'

export default {
  name: 'Product',

  // @@@ Components registration
  components: {
    PrimeRadio,
    PrimeDropdown,
    PrimeButton,
    ClothCompany,
    ClothEmployee,
    ProductDescription,
    ProductPriceDiscount,
    ProductFinalPrice,
    QuantityControl,
    Spinner,
    productParams,
    productFiles,
  },

  // @@@ Setup
  setup: () => ({
    productStore: useProductStore()
  }),

  // @@@ Data
  data: () => ({
    isLoading,
    isFotoramaInitialized: false,
  }),

  // @@@ mounted
  async mounted() {
    try {
      const productName = window.location.pathname.replace(/^.*\/(.+)$/, '$1')
      await this.productStore.fetchProductData(productName)

      const originalTitle = document.title
      document.title = this.product.name
      window.addEventListener('beforeunload', () => document.title = originalTitle)
    }
    catch(err) {
      cot.toastError(
        this.$t('product.something_went_wrong')
      )
    }

    this.$watch('isProductEmpty', (val, oldVal) => {
      this.$nextTick(() => window.dispatchEvent(new Event('resize')))
    }, {
      immediate: true
    })

    if (this.isBuyer) {
      this.productStore.clothSelector = 'ClothEmployee'
    }
  },

  // @@@ computed
  computed: {
    ...mapState(useProductStore, [
      'product',
      'isProductEmpty',
      // 'attributes',
      'isTool',
      'isCloth',
      'isClothCompany',
      'isClothEmployee',
      'isQuantityLocked',
      'quantityStep',
      'finalPrice',
      'productQuantity',
      'clothSelector',
      'isUserAuthorized',
      'withoutClient',
      'isSeller',
      'isBuyer',
      'isFavorite',
      'params',
      'files',
    ]),

    isHeartIconVisible() {
      return this.isUserAuthorized && !this.withoutClient
    },

    isSubmitEnabled() {
      if (this.isClothCompany) {
        return this.productStore.isClothCompanyValid
      }
      if (this.isClothEmployee) {
        return this.productStore.isClothEmployeeValid
      }
      return this.productQuantity > 0
    },

    productImages() {
      if (this.product?.image && this.product?.images) {
        return [this.product.image, ...this.product.images]
      }
      return ['/assets/images/default-product-img.png']
    },
  },

  // @@@ watch
  watch: {
    productImages: {
      handler(val) {
        this.resetCarousel()
      },
      deep: true
    }
  },

  // @@@ @methods@
  methods: {
    // -----------------------------------------------------------------------------------------
    // [ Reset carousel ] @@@ resetCarousel
    // -----------------------------------------------------------------------------------------
    resetCarousel() {
      const images = this.productImages.reduce((arr, val) => [...arr, { img: val, thumb: val }], [])

      if (this.isFotoramaInitialized) {
        $('.fotorama')
          .data('fotorama')
          .load(images) // Load new images in fotorama
      }
      else {
        $('.fotorama').fotorama({data: images}); // Init fotorama
        this.isFotoramaInitialized = true
      }
    },

    // -----------------------------------------------------------------------------------------
    // [ Add to cart ] @@@ addToCart
    // -----------------------------------------------------------------------------------------
    async addToCart(e) {
      try {
        await this.productStore.addToCart()
        cot.toastSuccess(
          this.$t('product.product_added_to_cart')
        )
        await fetchProductsInCart()
      }
      catch(err) {
        cot.toastError(
          this.$t('product.something_went_wrong')
        )
      }
    },

    // -----------------------------------------------------------------------------------------
    // [ Show dialog when user is not logged in ] @@@ showContactWithCompanyDialog
    // -----------------------------------------------------------------------------------------
    showContactWithCompanyDialog() {
      MicroModal.show('contact-with-company')
    },
  }
}
</script>

<style lang="scss" scoped>
.product-title {
  font-size: 2.25rem;
  font-weight: 700;
}

.spacer {
  width: 100%;
  margin-top: 2rem;
}

.description {
  margin-top: 32px;

  @media (max-width: 480px) {
    display: none;
  }

  &-desktop {
    display: block;
  }
  &-mobile {
    display: none;
  }
}

.controls {
  display: flex;
  gap: 1.5rem;

  button.btn-add-to-cart {
    display: flex;
    justify-content: center;
    align-items: center;
    flex: 0 0 264px;
    height: 40px;
    margin: 0;
  }
}

.in-stock {
  margin-top: 8px;

  &__desktop {
    display: block;
  }
  &__mobile {
    display: none;
  }
}

.cloth {
  &-selector {
    display: flex;
    gap: 1.5rem;
    margin-top: 2rem;

    label {
      cursor: pointer;
    }
  }

  &-content {
    margin-top: 2rem;
  }
}

@media (max-width: 480px) {
  .box {
    padding: 0;

    &-cloth {
      width: 100%;
      padding: 15px;
    }
  }

  .description {
    &-desktop {
      display: none;
    }
    &-mobile {
      display: block;
    }
  }

  .in-stock {
    &__desktop {
      display: none;
    }
    &__mobile {
      display: block;
      text-align: center;
      width: 100%;
    }
  }

  .controls {
    flex-wrap: wrap;
    justify-content: center;

    button.btn-add-to-cart {
      flex: 1 0 264px;
    }
  }
}
</style>
