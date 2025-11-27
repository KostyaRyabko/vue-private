<template>
  <ModalDialog ref="productDialog" type="alert" no-footer>
    <template #header>
      {{ product?.name }}
    </template>
    <product-card
      class="product-card-item"
      :product="product"
    />
  </ModalDialog>

  <!---
  ----- Spinner section
  ---->
  <teleport to="body">
    <spinner v-model="$isLoading.value" />
  </teleport>
</template>

<script>
import ModalDialog from '~/components/ui/modal/prime-modal-dialog'
import ProductCard from '~/components/product-card'
import api         from '~/api'

export default {
  name: 'Order',

  components: {
    ModalDialog,
    ProductCard,
  },

  data: () => ({
    product: null,
  }),

  mounted() {
    $(window).on('product.popup', async (e, payload) => {
      const params = {
        contact_id: payload.contact_id,
        contact_name: payload.contact_name,
      }
      try {
        const { data } = await api.getResourceProduct(payload.primaryId, payload.orderId, params)
        
        this.product = {...data?.data, ...params}
        this.$refs.productDialog.show()
      }
      catch(err) {
        console.log(err)
      }
    })
  }
}
</script>

<style lang="scss" scoped>
.product-card-item {
  margin: 8px;
}
</style>
