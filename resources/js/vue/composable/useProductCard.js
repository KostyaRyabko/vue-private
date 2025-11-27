import { ref, computed } from 'vue'
import { lang }          from '~/utils'
import useProduct        from '~/composable/useProduct'
import i18n              from '@js/lang/i18n-vue'

export default function useProductCard(product = {}) {
  
  const { addToCart } = useProduct()

  //
  // @@@ Data
  //
  const quantityStep = ref(product.sell_as ? 1 : product.quantity_per_package)
  const quantity = ref(quantityStep.value)

  //
  // @@@ Computed
  //
  const isOldPriceVisible = computed(() =>
    product.price_formatted !== product.user_price && !product.show_only_user_price
  )
  const isCloth = computed(() =>
    product.type.toLowerCase() === 'clothes'
  )
  const isSimpleClothProduct = computed(() =>
    isCloth.value && (product.attributes?.length === 0 || false)
  )
  const isClothAvailableForAddingToCart = computed(() =>
    isSimpleClothProduct.value && cot.user.isBuyer
  )
  const isAddToCartVisible = computed(() =>
    !isCloth.value ? true : isClothAvailableForAddingToCart.value
  )
  const isInFavorites = computed(() =>
    product.showFavorite && product.isFavorite
  )
  const iconHeart = computed(() =>
    `/assets/images/heroicons/solid/${isInFavorites.value ? 'heart-red':'heart'}.svg`
  )

  //
  // @@@ @Methods@
  //
  // =============================================================================================
  // @@@ navigateToProductPage
  // =============================================================================================
  function navigateToProductPage() {
    window.location.href = `${lang}/produkt/${product.slug}`
  }

  // =============================================================================================
  // @@@ addProductToCart
  // =============================================================================================
  async function addProductToCart(_product = null) {
    const productData = _product || product

    try {
      await addToCart({...productData, qty: quantity.value})
      await fetchProductsInCart()
      
      cot.toastSuccess(
        i18n.global.t('product.product_added_to_cart')
      )
    }
    catch(err) {
      cot.toastError(
        i18n.global.t('product.something_went_wrong')
      )
    }
  }

  return {
    quantityStep,
    quantity,
    
    isOldPriceVisible,
    isCloth,
    isSimpleClothProduct,
    isClothAvailableForAddingToCart,
    isAddToCartVisible,
    isInFavorites,
    iconHeart,

    navigateToProductPage,
    addProductToCart,
  }
}