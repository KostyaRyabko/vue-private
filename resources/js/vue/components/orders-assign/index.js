import OrderAssign from './OrderAssign';
import { createApp } from 'vue';
import vSelect from 'vue-select';
import i18n from '../../../lang/i18n-vue';
import pinia from '../../store';
import OpenIndicator from '../common/select/OpenIndicator.vue';
import Deselect from '../common/select/Deselect.vue';
import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'
import Popper from "vue3-popper";

vSelect.props.components.default = () => ({ OpenIndicator, Deselect });

const app = createApp(OrderAssign);

app
  .use(i18n)
  .use(pinia)
  .component('v-select', vSelect)
  .component('v-popper', Popper)
  .component('v-datepicker', VueDatePicker);

app.mount('#orderAssignComponent');
