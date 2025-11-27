import { createApp }      from 'vue';
import VueAwesomePaginate from "vue-awesome-paginate";
import vSelect            from "vue-select";
import Popper             from "vue3-popper";

import i18n               from "@js/lang/i18n-vue";

import pinia              from '~/store/index.js';
import OpenIndicator      from "~/components/common/select/OpenIndicator.vue";
import Deselect           from "~/components/common/select/Deselect.vue";
import router             from "~/routes/wishlist-router.js";
import PrimeVue           from 'primevue/config';
import PrimeConfig        from '~/config/prime';

import 'primevue/resources/themes/lara-light-teal/theme.css';

vSelect.props.components.default = () => ({ OpenIndicator, Deselect });

const app = createApp({ template: `<router-view />` });

app
  .use(router)
  .use(PrimeVue, PrimeConfig)
  .use(i18n)
  .use(pinia)
  .use(VueAwesomePaginate)
  .component('v-select', vSelect)
  .component('v-popper', Popper)
  .mount('#wishlistCategoriesComponent');
