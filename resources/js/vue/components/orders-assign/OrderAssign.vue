<template>
  <div class="wrapper driver-order-container">
    <div v-if="loading" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
      <common-loader/>
    </div>
    <div v-else class="box driver-orders-list-box order-dropzone">
      <div class="card-header d-flex w-100 justify-content-between align-items-center">
        <h5 class="card-title">{{ $t('driver_order.route_planning_title') }}</h5>
      </div>

      <div class="order-filter-button mb-3 mt-4" v-if="showHeader">
        <button class="cot-button" :class="{ active: showFilters }" v-on:click="showFilters = !showFilters">
          {{ $t('driver_order.filter') }}
          <i class="fas fa-sort-down"></i>
        </button>

        <a
          class="cot-button gray_dark goto_orders"
          :href="route('route-planning/drivers')"
          @click.prevent="driversButtonOnClick"
        >
          <svg fill="none" stroke="#FFFFFF" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"></path>
          </svg>
          <span>{{ $t('driver_order.drivers_button_label') }}</span>
        </a>
      </div>

      <div class="order-filter row mb-3" v-if="showFilters && showHeader">
        <div class="col-lg-6">
          <div class="input-group mb-3 d-sm-flex">
            <label class="filter-label">{{ $t('driver_order.delivery_date_filter_label') }}</label>
            <div class="d-flex w-100">
              <v-datepicker
                :locale="$i18n.locale"
                class="cot-datepicker flex"
                :placeholder="$t('driver_order.from_filter_label')"
                format="yyyy-MM-dd"
                v-model="dateFromFilter"
                auto-apply
                :enable-time-picker="false"
              >
              </v-datepicker>
              <span class="cot-input-separation">-</span>
              <v-datepicker
                :locale="$i18n.locale"
                class="cot-datepicker flex"
                :placeholder="$t('driver_order.to_filter_label')"
                format="yyyy-MM-dd"
                v-model="dateToFilter"
                auto-apply
                :enable-time-picker="false"
              >
              </v-datepicker>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="input-group mb-3">
            <v-select
              :options="shippingFilterList"
              id="shippingFilter"
              class="cot-select"
              :closeOnSelect="false"
              v-model="shippingFilter"
              multiple
              :placeholder="$t('driver_order.delivery_conditions_filter_label')"
            >
              <template v-slot:no-options>{{ $t('common.empty') }}</template>
              <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: shippingFilter.find(o => o.value === option.value ) }"
                ></span>
                <span>
                  {{ option.label }}
                </span>
              </template>
            </v-select>
          </div>
        </div>

        <div class="col-md-6">
          <div class="input-group mb-3 d-sm-flex">
            <label class="filter-label">{{ $t('driver_order.weight_filter_label') }}</label>
            <div class="d-flex w-100">
              <input
                class="cot-input flex"
                type="number"
                :placeholder="$t('driver_order.from_filter_label')"
                v-model="weightFromFilter"
              />
              <span class="cot-input-separation">-</span>
                <input
                class="cot-input flex"
                type="number"
                :placeholder="$t('driver_order.to_filter_label')"
                v-model="weightToFilter"
              />
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="input-group mb-3 d-sm-flex">
            <label class="filter-label">{{ $t('driver_order.volume_filter_label') }}</label>
            <div class="d-flex w-100">
              <input
                class="cot-input flex"
                type="number"
                :placeholder="$t('driver_order.from_filter_label')"
                v-model="volumeFromFilter"
              />
              <span class="cot-input-separation">-</span>
                <input
                class="cot-input flex"
                type="number"
                :placeholder="$t('driver_order.to_filter_label')"
                v-model="volumeToFilter"
              />
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl-4">
          <div class="input-group mb-3">
            <input
              class="cot-input search-input"
              type="text"
              :placeholder="$t('driver_order.street_filter_label')"
              v-model="addressFilter"
            />
          </div>
        </div>

        <div class="col-md-6 col-xl-4">
          <div class="input-group mb-3">
            <v-select
              :options="zipFilterList"
              id="zipFilter"
              class="cot-select"
              :closeOnSelect="false"
              v-model="zipFilter"
              multiple
              :placeholder="$t('driver_order.zip_filter_label')"
            >
              <template v-slot:no-options>{{ $t('common.empty') }}</template>
              <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: zipFilter.find(o => o.value === option.value ) }"
                ></span>
                <span>
                  {{ option.label }}
                </span>
              </template>
            </v-select>
          </div>
        </div>

        <div class="col-md-6 col-xl-4">
          <div class="input-group mb-3">
            <v-select
              :options="cityFilterList"
              id="cityFilter"
              class="cot-select"
              :closeOnSelect="false"
              v-model="cityFilter"
              multiple
              :placeholder="$t('driver_order.city_filter_label')"
              >
              <template v-slot:no-options>{{ $t('common.empty') }}</template>
              <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: cityFilter.find(o => o.value === option.value ) }"
                ></span>
                <span>
                  {{ option.label }}
                </span>
              </template>
            </v-select>
          </div>
        </div>

        <div class="col-md-6 col-xl-4">
          <div class="input-group mb-3">
            <input
              class="cot-input search-input"
              type="text"
              :placeholder="$t('driver_order.order_number_filter_label')"
              v-model="orderNumberFilter"
            />
          </div>
        </div>

        <div class="col-md-6 col-xl-4">
          <div class="input-group mb-3">
            <v-select
              :options="customerFilterList"
              id="customerFilter"
              class="cot-select"
              :closeOnSelect="false"
              v-model="customerFilter"
              multiple
              :placeholder="$t('driver_order.client_filter_label')"
            >
              <template v-slot:no-options>{{ $t('common.empty') }}</template>
              <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: customerFilter.find(o => o.value === option.value ) }"
                ></span>
                <span>
                  {{ option.label }}
                </span>
              </template>
            </v-select>
          </div>
        </div>

        <div class="col-md-6 col-xl-4">
          <div class="input-group mb-3 d-flex">
            <v-select
              class="flex cot-select"
              :placeholder="$t('driver_order.order_status_filter_label')"
              :options="collectedFilterList"
              v-model="collectedFilter"
            >
              <template #option="option">
                <span>
                  {{ option.label }}
                </span>
              </template>
            </v-select>
          </div>
        </div>

        <div class="col-12">
          <div class="input-group d-flex float-right" style="float: right;">
            <button class="cot-button" v-on:click="filterApplyButtonOnClick">
              {{ $t('driver_order.apply_filter_button') }}
            </button>

            <button class="cot-button gray clear-button" v-on:click="filterClearButtonOnClick">
              {{ $t('driver_order.clear_filter_button') }}
            </button>
          </div>
        </div>
      </div>

      <div class="mb-4 mt-4">
        <div class="order-separate">
          <span :class="{ active: showHeader }" v-on:click="showHeader = !showHeader">
            <i class="fas fa-sort-up"></i>
          </span>
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-xl-7">
          <div class="select-data-box" v-if="drivers && orders">
            <div class="input-group mr-lg-5 mr-md-3">
              <input
                class="cot-checkbox large-size"
                :class="{ disabled: ordersLoading }"
                name="selectAll"
                type="checkbox"
                id="selectAll"
                v-model="checkedAll"
                @change="changeCheckedAll()"
              />
              <label for="selectAll" class="cot-checkbox-label">{{ $t('driver_order.select_all_label') }}</label>
            </div>

            <span class="selected-count mr-lg-5 mr-md-3">{{ $t('driver_order.selected_label') }}: <b>{{ driverOrderStore.selectedOrders.length }}</b></span>

            <v-select
              class="flex mr-3 cot-select"
              :class="{ disabled: ordersLoading }"
              :placeholder="$t('driver_order.assign_driver_label')"
              :options="drivers"
              :disabled="!driverOrderStore.selectedOrders.length"
              label="name"
              v-model="assignedDriver"
            ></v-select>
          </div>
        </div>
        <div class="col-xl-5">
          <div class="sync-block justify-content-end d-xl-flex pr-4 pl-4 pl-xl-0">
            <span class="mr-2">{{ $t('driver_order.last_update') }}: {{ this.lastUpdateData }}</span>
            <button
              class="cot-button transparent sync-button p-0"
              :class="{ disabled: ordersLoading }"
              @click="updateOrders"
            >
              {{ $t('driver_order.update_page') }}
              <img alt="" width="24" src="/assets/images/heroicons/outline/arrow-path.svg" />
            </button>
          </div>
        </div>
      </div>

      <div
        class="driver-orders-list"
        :class="{ 'drag-enter': dragCounter, 'empty': !orders.length }"
        :data-empty-text="$t('driver_order.drag_orders_here')"
        style="overflow-y: auto"
        ref="driverOrderList"

        @dragenter="onOrdersListDragEnter"
        @dragleave="onOrdersListDragLeave"
        @dragover="onOrdersListDragOver"
        @drop="onOrdersDriversListDrop"
      >
        <common-driver-order
          v-for="order in filteredOrders"
          :key="order.id"
          :order="order"
          @contextmenu.prevent="orderOnContextmenu($event, order)"
          :loading="ordersLoading"
          :droppable="false"
          @orderDragend="onOrderDragend"
          :drivers="drivers"
          :action="assignOrderOnDriver"
          :checkCheckedAll="checkCheckedAll"
        />
      </div>
    </div>
  </div>
</template>

<script>
import { orderContextMixin, sortDrivers } from '../../mixins/driver-order-mixin';
import { useDriverOrderStore } from '../../store/driver-order-store';
import CommonLoader from '../common/CommonLoader';
import axios from '../../../common/axios';
import toast from '../../../components/toast';
import CommonDriverOrder from '../common/driver-order/CommonDriverOrder';
import i18n from '../../../lang/i18n-vue'; // for locale use i18n.global.locale
import route from '../../../common/route';

export default {
  name: 'OrderAssign',
  components: { CommonDriverOrder, CommonLoader },
  mixins: [orderContextMixin],

  setup() {
    return {
      driverOrderStore: useDriverOrderStore(),
    }
  },

  data() {
    return {
      orders: [],
      drivers: [],
      loading: false,
      ordersLoading: false,
      dragCounter: 0,
      showFilters: false,
      showHeader: true,
      lastUpdateData: null,

      shippingFilterList: [],
      cityFilterList: [],
      zipFilterList: [],
      customerFilterList: [],
      collectedFilterList: [
        {'label': i18n.global.t('driver_order.collected_filter_label'), value: 1},
        {'label': i18n.global.t('driver_order.not_collected_filter_label'), value: 0},
      ],

      shippingFilter: [],
      cityFilter: [],
      zipFilter: [],
      customerFilter: [],
      collectedFilter: null,

      dateFromFilter: null,
      dateToFilter: null,

      weightFromFilter: null,
      weightToFilter: null,

      volumeFromFilter: null,
      volumeToFilter: null,

      addressFilter: '',
      orderNumberFilter: '',

      activeFilters: {
        dateFrom: null,
        dateTo: null,
        weightFrom: null,
        weightTo: null,
        volumeFrom: null,
        volumeTo: null,
        address: '',
        orderNumber: '',
        shipping: [],
        zip: [],
        city: [],
        customer: [],
        collected: null,
      },

      driversWindow: null,

      checkedAll: null,
      assignedDriver: null,
    };
  },

  computed: {
    filteredOrders() {
      const dateFrom = this.activeFilters.dateFrom ? moment(this.activeFilters.dateFrom).startOf('day').valueOf(): null,
        dateTo = this.activeFilters.dateTo ? moment(this.activeFilters.dateTo).startOf('day').valueOf() : null;

      return this.orders.filter((order) => {
        let inFilter = true;

        if (
          dateFrom
          && (!order.due_date || moment(order.due_date).valueOf() < dateFrom)
        ) {
          inFilter = false;
        }
        else if (
          dateTo
          && (!order.due_date || moment(order.due_date).valueOf() > dateTo)
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.weightFrom
          && parseFloat(this.activeFilters.weightFrom) > parseFloat(order.weight)
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.weightTo
          && parseFloat(this.activeFilters.weightTo) < parseFloat(order.weight)
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.volumeFrom
          && parseFloat(this.activeFilters.volumeFrom) > parseFloat(order.volume)
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.volumeTo
          && parseFloat(this.activeFilters.volumeTo) < parseFloat(order.volume)
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.address.length
          && order.address.indexOf(this.activeFilters.address) === -1
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.orderNumber.length
          && order.id.toString().indexOf(this.activeFilters.orderNumber) === -1
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.customer.length
          && !this.activeFilters.customer.find((option) => parseInt(option.value) === parseInt(order.customer_id))
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.shipping.length
          && !this.activeFilters.shipping.find((option) => parseInt(option.value) === parseInt(order.shipping_id))
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.zip.length
          && !this.activeFilters.zip.find((option) => parseInt(option.value) === parseInt(order.zip))
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.city.length
          && !this.activeFilters.city.find((option) => String(option.value) === String(order.city))
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.collected
          && parseInt(this.activeFilters.collected.value) !== parseInt(order.collected)
        ) {
          inFilter = false;
        }

        return inFilter;
      });
    },
  },

  watch: {
    assignedDriver() {
      if (this.assignedDriver) {
        this.assignBulkAction(this.driverOrderStore.selectedOrders, this.assignedDriver);

        this.driverOrderStore.flushSelected();
        this.assignedDriver = null;
      }
    },
  },

  methods: {
    route,
    filterApplyButtonOnClick() {
      this.activeFilters = {
        dateFrom: this.dateFromFilter,
        dateTo: this.dateToFilter,
        weightFrom: this.weightFromFilter,
        weightTo: this.weightToFilter,
        volumeFrom: this.volumeFromFilter,
        volumeTo: this.volumeToFilter,
        address: this.addressFilter.trim(),
        orderNumber: this.orderNumberFilter.trim(),
        shipping: this.shippingFilter,
        zip: this.zipFilter,
        city: this.cityFilter,
        customer: this.customerFilter,
        collected: this.collectedFilter,
      };
    },

    filterClearButtonOnClick() {
      this.activeFilters = {
        dateFrom: null,
        dateTo: null,
        weightFrom: null,
        weightTo: null,
        volumeFrom: null,
        volumeTo: null,
        address: '',
        orderNumber: '',
        shipping: [],
        zip: [],
        city: [],
        customer: [],
        collected: null,
      };

      this.shippingFilter = [];
      this.cityFilter = [];
      this.zipFilter = [];
      this.customerFilter = [];
      this.collectedFilter = null;

      this.dateFromFilter = null;
      this.dateToFilter = null;

      this.weightFromFilter = null;
      this.weightToFilter = null;

      this.volumeFromFilter = null;
      this.volumeToFilter = null;

      this.addressFilter = '';
      this.orderNumberFilter = '';
    },

    /**
     * @param {function} [loading]
     */
    loadOrders(loading) {
      if (loading) {
        loading(true);
      }

      axios.get('/ajax/driver-order/ready-orders')
        .then((res) => {
          this.orders = res.data.data;
          this.drivers = res.data.meta?.drivers ? sortDrivers(res.data.meta.drivers) : [];
          this.generateFilterLists();

          this.lastUpdateData = moment().format('YYYY-MM-DD, HH:mm');
        })
        .catch((err) => {
          let errorText = 'Error';
          if (err.response?.data?.message) {
            errorText = (err.response?.data?.message);
          }

          toast(errorText, 'critic', { duration: 2000 });

          console.error(err);
        })
        .finally(() => {
          if (loading) {
            loading(false);
          }
        });
    },

    generateFilterLists() {
      this.shippingFilterList = [];
      this.cityFilterList = [];
      this.zipFilterList = [];
      this.customerFilterList = [];

      this.orders.forEach((order) => {
        if (!this.shippingFilterList.find((option) => parseInt(option.value) === parseInt(order.shipping_id))) {
          this.shippingFilterList.push({
            label: order.shipping_name,
            value: order.shipping_id,
          })
        }

        if (!this.cityFilterList.find((option) => option.value === order.city)) {
          this.cityFilterList.push({
            label: order.city,
            value: order.city,
          })
        }

        if (!this.zipFilterList.find((option) => parseInt(option.value) === parseInt(order.zip))) {
          this.zipFilterList.push({
            label: order.zip,
            value: order.zip,
          })
        }

        if (!this.customerFilterList.find((option) => parseInt(option.value) === parseInt(order.customer_id))) {
          this.customerFilterList.push({
            label: order.customer_name,
            value: order.customer_id,
          })
        }
      });

      // Sorting
      this.shippingFilterList.sort((a, b) => {
        const aValue = String(a.label).toLocaleLowerCase();
        const bValue = String(b.label).toLocaleLowerCase();

        if (aValue > bValue) {
          return 1;
        } else if (aValue < bValue) {
          return -1;
        }
        return 0;
      });

      this.cityFilterList.sort((a, b) => {
        const aValue = String(a.label).toLocaleLowerCase();
        const bValue = String(b.label).toLocaleLowerCase();

        if (aValue > bValue) {
          return 1;
        } else if (aValue < bValue) {
          return -1;
        }
        return 0;
      });

      this.zipFilterList.sort((a, b) => {
        const aValue = parseInt(a.label);
        const bValue = parseInt(b.label);

        if (aValue > bValue) {
          return 1;
        } else if (aValue < bValue) {
          return -1;
        }
        return 0;
      });

      this.customerFilterList.sort((a, b) => {
        const aValue = parseInt(a.label);
        const bValue = parseInt(b.label);

        if (aValue > bValue) {
          return 1;
        } else if (aValue < bValue) {
          return -1;
        }
        return 0;
      });
    },

    orderOnContextmenu(event, order) {
      this.showOrderContext(event, order, (driver) => {
        const orders = [...this.driverOrderStore.selectedOrders];
        if (!orders.find((o) => (o.id === order.id))) {
          orders.push(order);
        }

        this.driverOrderStore.flushSelected();

        this.assignBulkAction(orders, driver);

        /*this.assignOrder({
          order,
          driver,
          onAssigned: () => {
            this.loadOrders((isLoading) => {
              this.ordersLoading = isLoading;
              this.driversWindow?.postMessage('event.orders.updated');
            });
          }
        })*/
      });
    },

    assignOrderOnDriver(order, driver) {
      this.assignBulkAction([ order ], driver);
    },

    assignBulkAction(orders, driver) {
      this.ordersLoading = true;
      this.driversWindow?.postMessage('event.orders.updating');

      this.assignBulk(orders, driver)
        .then(() => {
          this.driversWindow?.postMessage('event.orders.updated');
          this.loadOrders((isLoading) => {
            this.ordersLoading = isLoading;
          })
        })
        .catch((err) => {
          toast(err.response?.data?.message ?? 'Error', 'critic', {duration: 2000});
          console.error(err);
          this.driversWindow?.post('event.orders.updating_error');
          this.ordersLoading = false;
        });
    },

    driversButtonOnClick() {
      const locale = i18n.global.locale;
      this.driversWindow = window.open(
        route('route-planning/drivers'),
        '_blank',
        'location=yes,scrollbars=yes,status=yes'
      );
    },

    onOrdersListDragEnter() {
      this.dragCounter++;
    },

    onOrdersListDragLeave() {
      this.dragCounter--;
    },

    onOrdersListDragOver(e) {
      e.preventDefault();
    },

    onOrdersDriversListDrop(e) {
      e.preventDefault();
      e.target.closest('.driver-orders-list').classList.remove('drag-enter');
      this.dragCounter = 0;

      const orders = JSON.parse(e.dataTransfer.getData('application/json'));

      if (orders) {
        this.assignBulkAction(orders);
      }

      return false;
    },

    onOrderDragend() {
      this.$refs.driverOrderList.classList.remove('drag-enter');
    },

    driverWindowMessageListener(message) {
      switch (message.data) {
        case 'event.drivers.updating':
          this.ordersLoading = true;
          break;
        case 'event.drivers.updated':
          this.driverOrderStore.flushSelected();
          this.ordersLoading = true;
          this.loadOrders((isLoading) => { this.ordersLoading = isLoading });
          break;
        case 'event.drivers.updating_error':
          this.ordersLoading = false;
          break;
      }
    },

    changeCheckedAll() {
      if (this.checkedAll) {
        this.orders.forEach((order) => {
          if (!this.driverOrderStore.isOrderSelected(order)) {
            this.driverOrderStore.processOrder(order);
          }
        });
      } else {
        this.driverOrderStore.flushSelected();
      }
    },

    checkCheckedAll() {
      this.checkedAll = this.driverOrderStore.selectedOrders.length === this.orders.length;
    },

    updateOrders() {
      if (!this.ordersLoading) {
        this.driverOrderStore.flushSelected();
        this.loadOrders((isLoading) => {
          this.ordersLoading = isLoading
        });
      }
    },
  },

  mounted() {
    this.loadOrders((isLoading) => {
      this.loading = isLoading
    });

    window.addEventListener('message', this.driverWindowMessageListener);
  },

  unmounted() {
    window.removeEventListener('message', this.driverWindowMessageListener);
  }
}
</script>

<style scoped>

</style>
