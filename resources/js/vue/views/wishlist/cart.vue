<template>
  <div>
    <Breadcrumbs
      v-if="wishlist"
      :links="[
          { link: '/wishlist', name: $t('wishlist.nav_favorite_lists') },
          { link: '/wishlist/' + wishlist?.id, name: wishlist?.name },
        ]"
      :current="$t('wishlist.add_to_cart')"
    />

    <div class="cot-line-separation pb-4 mb-2 mt-4"></div>

    <div class="wrapper">
      <div class="cot-content-page cot-cart-table float-left">
        <table class="tablesorter tablesorter-cot" style="overflow: auto">
          <thead>
          <tr>
            <th data-sorter="false">{{ $t('wishlist.table_col_name') }}</th>
            <th data-sorter="false">{{ $t('wishlist.table_col_price') }}</th>
            <th data-sorter="false">{{ $t('wishlist.table_col_your_price') }}</th>
            <th data-sorter="false" class="text-center">{{ $t('wishlist.table_col_quantity') }}</th>
            <th data-sorter="false">{{ $t('wishlist.table_col_total') }}</th>
            <th data-sorter="false" class="text-center">{{ $t('wishlist.table_col_actions') }}</th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="product in cartProducts">
            <td class="text-break custom-column text-nowrap">
              <a
                :href="route('produkt/' + product.slug || product.id)"
                class="cot-label-mobile-l-size"
              >
                <img src="/assets/images/heroicons/outline/arrow-top-right-on-square.svg" class="heroicon" alt="">
                {{ product.name }}
              </a>
            </td>
            <td class="text-nowrap">
              {{ product.price_format }} kr
            </td>
            <td class="text-nowrap">
              {{ product.user_price_format }} kr
            </td>
            <td class="text-center">
              <div class="d-flex">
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
            </td>
            <td class="text-nowrap">
              {{ formatPrice(product.user_price * product.quantity) }} kr
            </td>
            <td class="text-center" style="position: relative">
              <a v-on:click="deleteFromCart(product)" class="cursor-pointer">
                <small class="tooltip">
                  <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt="">
                  <span class="tooltiptext">{{ $t('wishlist.delete_product') }}</span>
                </small>
              </a>
            </td>
          </tr>
          </tbody>
        </table>
        <div class="d-flex d-md-none flex-row justify-content-center my-3">
          <div
            class="d-flex d-md-none flex-row justify-content-center my-3"
            v-if="(currentPage * currentRow) < total"
          >
            <button
              class="cot-button border-btn"
              :style="{'visibility': total > currentRow ? 'visible' : 'hidden'}"
              @click="loadMore"
            >
              {{ $t('wishlist.show_more') }}
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M8.99922 1.80078C8.60157 1.80078 8.27922 2.12314 8.27922 2.52078C8.27922 2.91843 8.60157 3.24078 8.99922 3.24078C12.1804 3.24078 14.7592 5.81961 14.7592 9.00078C14.7592 12.1819 12.1804 14.7608 8.99922 14.7608C5.81805 14.7608 3.23922 12.1819 3.23922 9.00078C3.23922 8.60314 2.91686 8.28078 2.51922 8.28078C2.12157 8.28078 1.79922 8.60314 1.79922 9.00078C1.79922 12.9772 5.02276 16.2008 8.99922 16.2008C12.9757 16.2008 16.1992 12.9772 16.1992 9.00078C16.1992 5.02432 12.9757 1.80078 8.99922 1.80078Z"
                      fill="#4A6671" />
              </svg>
            </button>
          </div>
        </div>

        <div
          class="row d-none d-md-flex my-3"
          v-if="total"
          :style="{'visibility': total > currentRow ? 'visible' : 'hidden'}"
        >
          <div class="col-12 mb-2">
            <div class="cot-vue-pagination">
              <vue-awesome-paginate
                :total-items="total"
                v-model="currentPage"
                :items-per-page="currentRow"
                :on-click="onPageClick"
              />
            </div>
          </div>
        </div>
      </div>

      <scroll-to-top style="bottom: 40%" />

      <div class="cot-column-right cart-column">
        <div class="cot-column-right-head mt-2">
          {{ $t('wishlist.cart_summary') }}
        </div>

        <div class="separate ml-3 mr-3"></div>

        <div class="cot-column-right-content pb-3 mt-2">
          <div class="row mb-2">
            <div class="col-8 cart-item-name">{{ $t('wishlist.cart_list_price') }}</div>
            <div class="col-4 cart-total">{{ formatPrice(calcTotalAmount) }} <span class="cart-unit">kr</span></div>
          </div>
          <div class="row mt-2">
            <div class="col-8 cart-item-name">{{ $t('wishlist.cart_discount') }}</div>
            <div class="col-4 cart-discount">{{ formatPrice(calcTotalAmount - calcTotal) }} <span
              class="cart-unit">kr</span></div>
          </div>
        </div>

        <div class="separate ml-3 mr-3"></div>

        <div class="add-to-cart-block">
          <div class="row mb-3">
            <div class="col-6 cart-item-name">{{ $t('wishlist.cart_your_price') }}</div>
            <div class="col-6 cart-total">{{ formatPrice(calcTotal) }} <span class="cart-unit">kr</span></div>
          </div>
          <button
            class="cot-button"
            :disabled="isLoading.value || !cartProducts.length"
            v-on:click="addListToCart"
          >
            {{ $t('wishlist.actions_add_list_to_cart') }}
          </button>
        </div>
      </div>
    </div>

    <teleport to="body">
      <spinner v-model="isLoading.value" />
    </teleport>
  </div>
</template>

<script>
import axios from '@js/common/axios';
import toast from '@js/components/toast';
import route from '@js/common/route';
import { isLoading } from '@js/common/axios';
import { onBeforeRouteLeave } from 'vue-router';

import useCart from '~/composable/cart';
import Breadcrumbs from '~/components/ui/breadcrumbs.vue';
import Spinner from '~/components/ui/modal/spinner';
import ScrollToTop from '~/components/ui/scroll-to-top';

export default {
  name: 'WishlistCart',

  components: {
    ScrollToTop,
    Breadcrumbs,
    Spinner
  },

  setup() {
    const { addToCart, isActionLoading } = useCart();

    onBeforeRouteLeave((to, from, next) => {
      localStorage.removeItem('productIds');
      next();
    });

    return {
      addToCart,
      isActionLoading
    };
  },

  data() {
    return {
      isLoading,
      wishlist: null,
      products: [],
      currentPageProducts: [],
      wishlistCategoryId: 0,
      isShowMoreVisible: false,

      currentPage: 1,
      currentRow: 12,
      total: 0
    };
  },

  mounted() {
    this.wishlistCategoryId = this.$route.params.id;
    this.loadWishlistInfo();
    this.getWishlistProducts();
  },

  computed: {
    cartProducts() {
      return this.currentPageProducts.filter(product => !product.delete);
    },

    calcTotalAmount() {
      let total = 0;
      this.products.forEach(product => total += product.quantity * product.price);
      return total;
    },

    calcTotal() {
      let total = 0;
      this.products.forEach(product => total += product.quantity * product.user_price);
      return total;
    }
  },

  methods: {
    route,

    formatPrice(price) {
      return price.toFixed(2).toString().replace('.', ',');
    },

    modifyCount(product, factor) {
      let step = product.sell_as ? 1 : product.quantity_per_package;

      product.quantity = Math.floor(Number(product.quantity));

      product.quantity += factor * step;
      if (product.quantity < step) {
        product.quantity = step;
      }
    },

    loadWishlistInfo() {
      axios
          .get( '/ajax/wishlist-category/' + this.wishlistCategoryId)
          .then((res) => {
            if (res.data.success) {
              this.wishlist = res.data.wishlist;
            }
          })
          .catch(e =>
              console.log('-- ERROR --', e)
          )
    },

    getWishlistProducts() {
      axios.get('/ajax/wishlist/products/' + this.wishlistCategoryId, {
        params: {
          limit: 10000
        }
      }).then((res) => {
        if (res.data?.success) {
          const savedProductIds = this.loadProductIds();
          if (savedProductIds.length === 0) {
            this.products = res.data.products.map((product) => {
              product.quantity = product?.sell_as ? 1 : product?.quantity_per_package;
              return product;
            });
          } else {
            this.products = res.data.products.filter(product => savedProductIds.includes(product.id)).map((product) => {
              product.quantity = product?.sell_as ? 1 : product?.quantity_per_package;
              return product;
            });
          }

          this.total = this.products.length;
          this.updateCurrentPageProductsForPage();
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },

    deleteFromCart(product) {
      this.products = this.products.filter(p => p !== product);
      this.total = this.products.length;

      this.saveProductIds();

      if (this.total === 0) {
        this.$router.push({name: 'wishlistDetails', params: {id: this.wishlistCategoryId}});
      } else {
        this.refillCurrentPageAfterDeletion();
      }
    },

    saveProductIds() {
      const productIds = this.products.map(p => p.id);
      localStorage.setItem('productIds', JSON.stringify(productIds));
    },

    loadProductIds() {
      const productIds = localStorage.getItem('productIds');
      return productIds ? JSON.parse(productIds) : [];
    },

    refillCurrentPageAfterDeletion() {
      const startIndex = (this.currentPage - 1) * this.currentRow;
      let endIndex = startIndex + this.currentRow;

      this.currentPageProducts = this.products.slice(startIndex, Math.min(endIndex, this.products.length));

      while (this.currentPageProducts.length < this.currentRow && endIndex < this.total) {
        const additionalCount = this.currentRow - this.currentPageProducts.length;
        const additionalProducts = this.products.slice(endIndex, endIndex + additionalCount);
        this.currentPageProducts.push(...additionalProducts);
        endIndex += additionalProducts.length;
      }

      if (this.currentPageProducts.length === 0 && this.currentPage > 1) {
        this.currentPage--;
        this.refillCurrentPageAfterDeletion();
      }
    },

    async addListToCart() {
      try {
        const products = this.products
          .filter(product => product?.quantity >= 1)
          .map(product => ({
            primary_id: product?.primary_id,
            quantity: product?.quantity
          }));

        this.isLoading.value = true;
        await this.addToCart(this.wishlistCategoryId, products);
        this.$router.push({ name: 'wishlist' });
      } catch (error) {
        console.error('error', error);
      } finally {
        this.isLoading.value = false;
      }
    },

    onPageClick(pageNumber) {
      this.currentPage = pageNumber;
      this.updateCurrentPageProductsForPage();
    },

    loadMore() {
      if ((this.currentPage * this.currentRow) < this.total) {
        this.currentPage += 1;
        this.updateCurrentPageProducts();
      }
    },

    updateCurrentPageProductsForPage() {
      const startIndex = (this.currentPage - 1) * this.currentRow;
      const endIndex = startIndex + this.currentRow;

      this.currentPageProducts = this.products.slice(startIndex, endIndex);
    },

    updateCurrentPageProducts() {
      const startIndex = 0;
      const endIndex = this.currentPage * this.currentRow;

      this.currentPageProducts = this.products.slice(startIndex, endIndex);
    },
  }
};
</script>
