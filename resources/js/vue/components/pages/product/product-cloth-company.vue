<template>
  <div class="company">
    <div v-if="isAttributesVisible" class="attributes">
      <template v-for="(attribute, index) in attributes" :key="index">
        <prime-dropdown
          class="dropdown-attributes"
          :placeholder="attribute.label"
          :autoOptionFocus="false"
          :options="attribute.values"
          optionLabel="value"
          v-model="productStore.selectedCompanyAttributes[attribute.label.toLowerCase()]"
          @change="onAttributeChange(attribute)"
        />
      </template>
    </div>
  </div>
</template>

<script>
import { mapState }    from 'pinia'
import api             from '~/api'
import QuantityControl from '~/components/ui/quantity-control'
import PrimeDropdown from 'primevue/dropdown'
import useProductStore from '~/store/product'

export default {
  name: 'ClothCompony',

  components: {
    QuantityControl,
    PrimeDropdown,
  },

  setup: () => ({
    productStore: useProductStore()
  }),

  computed: {
    ...mapState(useProductStore, [
      'attributes',
      'selectedCompanyAttributes',
      'isClothCompanyValid',
    ]),

    isAttributesVisible() {
      return this.attributes.length > 0
    }
  },

  methods: {
    onAttributeChange(attribute) {
      const isValid = this.isClothCompanyValid

      isValid && this.getVariations().catch(() => {
        delete this.productStore.selectedCompanyAttributes[attribute.label.toLowerCase()]
      })
    },
    async getVariations() {
      try {
        const variation = await this.productStore.fetchVariation(this.selectedCompanyAttributes)
        this.productStore.setCompanyVariation(variation)
        
        return variation
      }
      catch(err) {
        cot.toastError(err)
        throw err
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.company {
  .attributes {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;

    .dropdown {
      &-attributes {
        width: 160px;
      }
    }
  }
}

@media (max-width: 480px) {
  .company {
    .dropdown-attributes {
      display: flex;
      flex: 1 1 144px;
    }
  }
}
</style>
