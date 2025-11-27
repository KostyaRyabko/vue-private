import toast   from '@js/components/toast';
import i18n    from '@js/lang/i18n-vue';
import { ref } from 'vue';

export default function useCart() {
  const isActionLoading = ref(false);

  async function addToCart(wishlistId, products) {
    isActionLoading.value = true;

    return axios.post(
      '/ajax/wishlist/add-to-cart',
      {
        id: wishlistId,
        products,
      }
    )
    .then((res) => {
      if (res.data?.success) {
        if (products.length === 1) {
          toast(i18n.global.t('wishlist.product_was_successfully_added_to_cart'), 'success', {duration: 2000});
        } else {
          toast(i18n.global.t('wishlist.favorite_list_was_successfully_added_to_cart'), 'success', {duration: 2000});
        }

        if (typeof fetchProductsInCart !== 'undefined') {
          fetchProductsInCart();
        }
      } else {
        let errorText = 'Error';
        toast(errorText, 'critic', { duration: 2000 });
      }
    })
    .finally(() => isActionLoading.value = false)
  }

  return { addToCart, isActionLoading };
}
