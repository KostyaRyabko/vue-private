import { createApp } from 'vue';
import { createPinia } from 'pinia';
import PrimeVue from 'primevue/config';
import PrimeConfig from '~/config/prime'
import Product from '~/views/product'
import i18n from "@js/lang/i18n-vue";
import useProductStore from '~/store/product'

import 'primevue/resources/themes/lara-light-teal/theme.css'

const root = document.querySelector('#product-details')
root.innerHTML = ''

const app = createApp({
  template: `<product /> `,
  components: { Product },
});

app
  .use(i18n)
  .use(createPinia())
  .use(PrimeVue, PrimeConfig)
  .mount(root);

const store = useProductStore()

store.setFlags({
  withoutClient:    !!root.dataset.withoutClient,
  isUserAuthorized: !!root.dataset.authUser,
  isSeller:         !!root.dataset.isSeller,
  isFavorite:       !!root.dataset.isFavorite,
  isPackage:        !!root.dataset.isPackage,
})

store.elements = root.dataset.elements
