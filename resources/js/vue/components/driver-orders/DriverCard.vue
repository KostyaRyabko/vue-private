<template>
  <div
    class="box driver-card"
    :class="{ loading, 'drag-enter': dragCounter }"
    ref="driverCard"

    :data-empty-text="$t('driver_order.drag_orders_here')"
    @dragenter="onDragenter"
    @dragleave="onDragleave"
    @drop="onDrop"
    @dragover="onDragover"
  >
    <div class="driver-card-header mb-2">
      <h6 class="mb-0">{{ driver.name }}</h6>
      <span class="driver-car-number">{{ driver.car_number }}</span>
    </div>
    <div class="driver-orders-list-wrapper">
      <div
        class="driver-orders-list"
        :class="{ 'empty': !filteredOrders.length }"
        :data-empty-text="$t('driver_order.drag_orders_here')"
      >
        <common-driver-order
          v-for="order in filteredOrders"
          :key="order.id"
          :order="order"
          :isDriverPage="true"
          @contextmenu.prevent="orderOnContextmenu($event, order)"
          @dropped="orderOnDropped"
          @orderDragend="() => { $emit('orderDragend', $event) }"
        />
      </div>
    </div>
  </div>
</template>

<script>
import CommonDriverOrder from '../common/driver-order/CommonDriverOrder';
export default {
  name: 'DriverCard',
  components: { CommonDriverOrder },
  props: {
    loading: {
      type: Boolean,
      default: false,
    },
    driver: {
      type: Object,
      required: true,
    },
    activeFilters: {
      type: Object,
      required: false,
    }
  },

  data() {
    return {
      dragCounter: 0,
    };
  },

  computed: {
    filteredOrders() {
      return this.driver.orders.filter((order) => {
        let inFilter = true;

        if (
          this.activeFilters.collected
          && parseInt(this.activeFilters.collected.value) !== parseInt(order.collected)
        ) {
          inFilter = false;
        }

        return inFilter;
      });
    },
  },

  methods: {
    orderOnContextmenu(e, order) {
      e.order = order;
      this.$emit('orderOnContextmenu', e);
    },

    onDragenter(e) {
      this.dragCounter++;
    },

    onDragleave(e) {
      this.dragCounter--;
    },

    orderOnDropped(e) {
      this.dragCounter = 0;
      this.$emit('orderOnDropped', e);
    },

    onDrop(e) {
      this.dragCounter = 0;
      const orders = JSON.parse(e.dataTransfer.getData('application/json'));

      if (orders) {
        this.orderOnDropped({
          droppedOrders: orders,
          droppedOnOrder: this.driver.orders[this.driver.orders.length],
          dropPosition: 'right',
        });
      }

      return false;
    },

    onDragover(e) {
      e.preventDefault();
    }
  },
}
</script>

<style scoped>

</style>