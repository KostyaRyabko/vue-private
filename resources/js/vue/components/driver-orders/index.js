import vSelect from 'vue-select';
import pinia from '../../store';
import DriverOrders from './DriverOrders';
import { createApp } from 'vue';
import i18n from '../../../lang/i18n-vue';
import OpenIndicator from '../common/select/OpenIndicator.vue';
import Deselect from '../common/select/Deselect.vue';
import Popper from "vue3-popper";

vSelect.props.components.default = () => ({ OpenIndicator, Deselect });

const app = createApp(DriverOrders);

app
  .use(pinia)
  .use(i18n)
  .component('v-select', vSelect)
  .component('v-popper', Popper);

app.mount('#driverOrdersComponent');