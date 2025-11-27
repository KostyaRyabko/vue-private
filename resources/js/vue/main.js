import { createApp }      from 'vue';
import { createPinia }    from 'pinia';
import { plugins }        from '~/plugins'
import VueAwesomePaginate from "vue-awesome-paginate";
import PrimeVue           from 'primevue/config';
import PrimeButton        from 'primevue/button'
import PrimeTooltip       from 'primevue/tooltip';
import PrimeConfig        from '~/config/prime'
import config             from '~/config'
import Spinner            from '~/components/ui/modal/spinner'
import router             from "~/routes";
import i18n               from "@js/lang/i18n-vue";

import 'primevue/resources/themes/lara-light-teal/theme.css'

const app = createApp({
  template: `
    <Suspense>
      <router-view />
    </Suspense>
  `
});

console.log('-- MAIN --')

app
  .use(i18n)
  .use(PrimeVue, PrimeConfig)
  .use(VueAwesomePaginate)
  .use(createPinia())
  .use(router)
  .use(plugins)
  .directive('tooltip', PrimeTooltip)
  .component('PrimeButton', PrimeButton)
  .component('Spinner', Spinner)
  .mount('#vue-main-app');
