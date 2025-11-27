<template>
  <div class="box">
    <div class="cloth-selector">
      <div class="radio">
        <prime-radio
          v-model="productStore.clothSelector"
          inputId="cloth-company"
          value="ClothCompany"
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
        <component
          :is="clothSelector"
          @change-attribute="selectedAttributes = $event"
          @change-employee="selectedEmployees = $event"
        />
      </keep-alive>
    </div>

    <div class="mt-4 controls">
      <!-- Quantity Control -->
      <quantity-control
        v-if="clothSelector !== 'ClothEmployee'"
        v-model="productStore.productQuantity"
        :step="quantityStep"
        :min-value="quantityStep"
        :is-locked="isQuantityLocked"
      />

      <!-- Submit button -->
      <button
        type="button"
        class="btn-add-to-cart button is-primary"
        :class="{'is-loading': isLoading.value}"
        :disabled="!isSubmitEnabled"
        @click="addToCart"
      >
        {{ $t('product.add_to_cart') }}
      </button>
    </div>

    <!-- In stock -->
    <div v-if="isSeller && product.inStock > 0" class="mt-2">
      {{ $t('product.stock') }}: {{ product.inStock }} pc
    </div>
  </div>
</template>

<script>
export default {
  name: '',

  components: {
  },

  props: {
  },

  data: () => ({
  }),

  setup: (props, context) => ({
  }),
}
</script>

<style lang="scss" scoped>
</style>
