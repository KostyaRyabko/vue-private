<template>
  <div class="wrapper driver-order-container">
    <div v-if="loading" style="min-height: 100vh" class="d-flex justify-content-center align-items-center">
      <common-loader/>
    </div>
    <div
      v-else
      class="box driver-orders-list-box drivers-page"
    >
      <div class="card-header d-flex w-100 justify-content-between align-items-center">
        <h5 class="card-title">{{ $t('driver_order.drivers_title') }}</h5>
      </div>

      <div class="order-filter-button mb-4 mt-4" v-if="showHeader">
        <button class="cot-button" :class="{ active: showFilters }" v-on:click="showFilters = !showFilters">
          {{ $t('driver_order.filter') }}
          <i class="fas fa-sort-down"></i>
        </button>

        <a class="cot-button gray_dark goto_orders" :href="($i18n.locale !== 'sv' ? '/' + $i18n.locale : '') + '/route-planning'">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#FFFFFF" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
          </svg>
          <span>{{ $t('driver_order.orders_button_label') }}</span>
        </a>
      </div>

      <div class="order-filter row mb-3" v-if="showFilters && showHeader">
        <div class="col-md-6 col-xl-4">
          <div class="input-group mb-3">
            <v-select
              :options="driverFilterList"
              id="driverFilter"
              class="cot-select"
              :closeOnSelect="false"
              v-model="driverFilter"
              multiple
              :placeholder="$t('driver_order.driver_filter_label')"
            >
              <template v-slot:no-options>{{ $t('common.empty') }}</template>
              <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: driverFilter.find(o => o.value === option.value ) }"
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
              :options="carNumberFilterList"
              id="carNumberFilter"
              class="cot-select"
              :closeOnSelect="false"
              v-model="carNumberFilter"
              multiple
              :placeholder="$t('driver_order.car_number_filter_label')"
            >
              <template v-slot:no-options>{{ $t('common.empty') }}</template>
              <template #option="option">
                <span
                  class="cot-checkbox"
                  :class="{ checked: carNumberFilter.find(o => o.value === option.value ) }"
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
              class="cot-select"
              :placeholder="$t('driver_order.order_status_filter_label')"
              :options="collectedFilterList"
              v-model="collectedFilter"
            >
            </v-select>
          </div>
        </div>

        <div class="col-12">
          <div class="input-group" style="float:right;">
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
        <div class="col-xl-12">
          <div class="sync-block justify-content-end d-sm-flex pr-4 pl-4">
            <span class="mr-2">{{ $t('driver_order.last_update') }}: {{ this.lastUpdateData }}</span>
            <button
              class="cot-button transparent sync-button p-0"
              :class="{ disabled: driversLoading }"
              @click="updateDrivers"
            >
              {{ $t('driver_order.update_page') }}
              <img alt="" width="24" src="/assets/images/heroicons/outline/arrow-path.svg" />
            </button>
          </div>
        </div>
      </div>

      <div class="driver-orders-listing">
        <div class="driver-card-wrapper"
          v-for="driver in filteredDrivers"
          :key="driver.id"
        >
          <driver-card
            :driver="driver"
            :loading="driversLoading"
            :activeFilters="activeFilters"
            @orderOnContextmenu="orderOnContextmenu"
            @orderOnDropped="orderOnDropped($event, driver)"
            @orderDragend="orderOnDragend"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from '../../../common/axios';
import toast from '../../../components/toast';
import { orderContextMixin, sortDrivers } from '../../mixins/driver-order-mixin';
import { useDriverOrderStore } from '../../store/driver-order-store';
import CommonLoader from '../common/CommonLoader';
import DriverCard from './DriverCard';
import i18n from '../../../lang/i18n-vue'; // for locale use i18n.global.locale

export default {
  name: 'DriverOrders',
  components: { DriverCard, CommonLoader },
  mixins: [orderContextMixin],

  setup() {
    return {
      driverOrderStore: useDriverOrderStore(),
    }
  },

  data() {
    return {
      loading: false,
      drivers: [],
      driversLoading: false,
      showFilters: false,
      showHeader: true,
      lastUpdateData: null,

      driverFilterList: [],
      carNumberFilterList: [],
      collectedFilterList: [
        {'label': i18n.global.t('driver_order.collected_filter_label'), value: 1},
        {'label': i18n.global.t('driver_order.not_collected_filter_label'), value: 0},
      ],

      driverFilter: [],
      carNumberFilter: [],
      collectedFilter: null,

      activeFilters: {
        driver: [],
        carNumber: [],
        collected: null,
      },
    }
  },

  computed: {
    filteredDrivers() {
      return this.drivers.filter((driver) => {
        let inFilter = true;

        if (
          this.activeFilters.driver.length
          && !this.activeFilters.driver.find((option) => parseInt(option.value) === parseInt(driver.id))
        ) {
          inFilter = false;
        }
        else if (
          this.activeFilters.carNumber.length
          && !this.activeFilters.carNumber.find((option) => parseInt(option.value) === parseInt(driver.id))
        ) {
          inFilter = false;
        }

        return inFilter;
      });
    },
  },

  methods: {
    /**
     * @param {function} [loading]
     */
    loadDrivers(loading = () => {}) {
      loading(true);

      axios.get('/ajax/driver-order/drivers')
        .then((res) => {
          this.drivers = res.data.data ? sortDrivers(res.data.data) : [];
          this.generateFilterLists();

          this.lastUpdateData = moment().format('YYYY-MM-DD, HH:mm');
        })
        .catch((err) => {
          let errorText = 'Error';
          if (err.response?.data?.message) {
            errorText = (err.response?.data?.message);
          }
          toast(errorText, 'critic', { duration: 2000 });
        })
        .finally(() => {
          loading(false);
        });
    },

    orderOnContextmenu(event) {
      const order = event.order;

      this.showOrderContext(event, order, (driver) => {
        this.driversLoading = true;

        const orders = [...this.driverOrderStore.selectedOrders];
        if (!orders.find((o) => (o.id === order.id))) {
          orders.push(order);
        }

        this.driverOrderStore.flushSelected();

        this.orderOnDropped({droppedOrders: orders}, driver);
      });
    },

    orderOnDropped({ droppedOrders, droppedOnOrder, dropPosition }, driver) {
      let currentOrder = null;

      droppedOrders.forEach((order) => {
        currentOrder = this.addOrderToDriver({
          droppedOrder: order,
          droppedOnOrder: currentOrder ?? droppedOnOrder,
          dropPosition: currentOrder ? 'right' : dropPosition,
        }, driver);
      });

      this.driversLoading = true;
      window.opener?.postMessage('event.drivers.updating');

      const ordersToAssign = driver.orders.map((order, index) => ({
        ...order,
        driver_id: driver.id ?? null,
        shipping_order: index,
      }));

      this.assignBulk(ordersToAssign, driver)
        .then(() => {
          window.opener?.postMessage('event.drivers.updated');
          this.loadDrivers((isLoading) => {
            this.driversLoading = isLoading;
          })
        })
        .catch((err) => {
          this.driversLoading = false;
          toast(err.response?.data?.message ?? 'Error', 'critic', {duration: 2000});
          window.opener?.postMessage('event.drivers.updating_error');
        });
    },

    addOrderToDriver({ droppedOrder, droppedOnOrder, dropPosition }, driver) {
      if (droppedOrder.driver_assign_id) {
        const oldDriver = this.drivers.find((driver) => driver.id === droppedOrder.driver_assign_id);
        if (oldDriver) {
          const orderOldIndex = oldDriver.orders.findIndex((order) => order.id === droppedOrder.id);

          if (orderOldIndex > -1) {
            oldDriver.orders.splice(orderOldIndex, 1);
          }
        }
      }

      let insertIndex = driver.orders.length + 1;

      if (droppedOnOrder) {
        insertIndex = driver.orders.findIndex((order) => order.id === droppedOnOrder.id);

        if (dropPosition === 'right') {
          insertIndex++;
        }
      }

      droppedOrder.driver_assign_id = driver.id;
      driver.orders.splice(insertIndex, 0, droppedOrder);

      return droppedOrder;
    },

    orderOnDragend() {
      this.driverOrderStore.flushSelected();
    },

    parentWindowMessageListener(message) {
      switch (message.data) {
        case 'event.orders.updating':
          this.driversLoading = true;
          break;
        case 'event.orders.updated':
          this.loadDrivers((isLoading) => {
            this.driversLoading = isLoading;
          });
          break;
        case 'event.orders.updating_error':
          this.driversLoading = false;
          break;
      }
    },

    filterApplyButtonOnClick() {
      this.activeFilters = {
        driver: this.driverFilter,
        carNumber: this.carNumberFilter,
        collected: this.collectedFilter,
      };
    },

    filterClearButtonOnClick() {
      this.activeFilters = {
        driver: [],
        carNumber: [],
        collected: null,
      };

      this.driverFilter = [];
      this.carNumberFilter = [];
      this.collectedFilter = null;
    },

    generateFilterLists() {
      this.driverFilterList = [];
      this.carNumberFilterList = [];

      this.drivers.forEach((driver) => {
        if (!this.driverFilterList.find((option) => parseInt(option.value) === parseInt(driver.id))) {
          this.driverFilterList.push({
            label: driver.name,
            value: driver.id,
          })
        }

        if (!this.carNumberFilterList.find((option) => parseInt(option.label) === parseInt(driver.car_number))
          && driver.car_number.length) {
          this.carNumberFilterList.push({
            label: driver.car_number,
            value: driver.id,
          })
        }
      });

      // Sorting
      this.driverFilterList.sort((a, b) => {
        const aValue = String(a.label).toLocaleLowerCase();
        const bValue = String(b.label).toLocaleLowerCase();

        if (aValue > bValue) {
          return 1;
        } else if (aValue < bValue) {
          return -1;
        }
        return 0;
      });

      this.carNumberFilterList.sort((a, b) => {
        const aValue = String(a.label).toLocaleLowerCase();
        const bValue = String(b.label).toLocaleLowerCase();

        if (aValue > bValue) {
          return 1;
        } else if (aValue < bValue) {
          return -1;
        }
        return 0;
      });
    },

    updateDrivers() {
      if (!this.driversLoading) {
        this.driverOrderStore.flushSelected();
        this.loadDrivers((isLoading) => {
          this.driversLoading = isLoading
        });
      }
    },
  },

  mounted() {
    this.loadDrivers((isLoading) => {
      this.loading = isLoading;
    });

    window.addEventListener('message', this.parentWindowMessageListener);
  },

  unmounted() {
    window.removeEventListener('message', this.parentWindowMessageListener);
  }
}
</script>

<style scoped>

</style>
