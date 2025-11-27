<template>
  <div
    class="driver-order-wrapper"
    :draggable="draggable"
    :data-order-id="order.id"
    @dragstart="onDragStart"
    @dragend="onDragEnd"
    @dragenter="onDragEnter"
    @dragleave="onDragLeave"
    @drop="onDrop"
    @dragover="onDragOver"
  >
    <div
      class="driver-order"
      :class="{
        loading,
        'order-draggable': draggable,
        'selected': driverOrderStore.isOrderSelected(order),
        'opened': showMoreInfo,
      }"
      @click="onClick"
    >
      <div class="order-title not-selected" :style="{ backgroundColor: orderBGColor, color: orderTextColor }" @click="showMoreOnClick">
        <h4 class="title d-flex justify-content-between align-items-start">
          <span>
            #{{ order.id }}

            <v-popper
              v-if="order.collected"
              :hover="true"
              placement="top"
              :content="$t('driver_order.card_collected_order')"
            >
              <i class="fas fa-check-circle"></i>
            </v-popper>

            <v-popper
              v-if="!order.collected && order.is_rest"
              :hover="true"
              placement="top"
              :content="$t('driver_order.card_rest_order')"
            >
              <svg class="rest-order-label" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14 8C14 11.3137 11.3137 14 8 14C4.68629 14 2 11.3137 2 8C2 4.68629 4.68629 2 8 2C11.3137 2 14 4.68629 14 8Z"
                      :fill="orderTextColor" :stroke="orderTextColor"
                      stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                />
                <path d="M5.83911 10.6667V4.84851H8.13457C8.57396 4.84851 8.94896 4.92711 9.25957 5.08431C9.57207 5.23961 9.80976 5.46025 9.97263 5.74624C10.1374 6.03033 10.2198 6.36461 10.2198 6.74908C10.2198 7.13544 10.1365 7.46783 9.96979 7.74624C9.80313 8.02275 9.56165 8.23487 9.24536 8.3826C8.93097 8.53033 8.55029 8.60419 8.10332 8.60419H6.56638V7.61556H7.90445C8.1393 7.61556 8.33438 7.58336 8.48968 7.51897C8.64498 7.45457 8.76051 7.35798 8.83627 7.22919C8.91392 7.1004 8.95275 6.94037 8.95275 6.74908C8.95275 6.5559 8.91392 6.39302 8.83627 6.26044C8.76051 6.12787 8.64404 6.02749 8.48684 5.95931C8.33154 5.88923 8.13551 5.85419 7.89877 5.85419H7.06923V10.6667H5.83911ZM8.98116 8.01897L10.4272 10.6667H9.06923L7.65445 8.01897H8.98116Z"
                      :fill="orderBGColor"
                />
              </svg>
            </v-popper>
          </span>
          <i class="fas fa-sort-down"></i>
        </h4>
        <div v-if="showMoreInfo" class="sub-title">{{ $t('driver_order.order_date') }}: {{ order.created_at }}</div>
      </div>
      <div class="order-info">
        <div v-if="!showMoreInfo" class="order-preview">
          <p>{{ order.shipping_name }}</p>
          <p>{{ order.address }}</p>
          <p>{{ order.zip }}, {{ order.city }}</p>

          <img
            v-if="order.client_message || order.note"
            class="has-comments-icon"
            src="/assets/images/heroicons/outline/chat-bubble-left-ellipsis.svg"
          />
        </div>
        <template v-else>
          <div class="order-info__block">
            <div class="order-info__block_title">{{ $t('driver_order.client_details') }}</div>
            <p>
              <span>{{ $t('driver_order.address') }}:</span>
              {{ order.address }} <br /> {{ order.zip }}, {{ order.city }}
            </p>
            <p>
              <span>{{ $t('driver_order.object') }}:</span>
              {{ order.object }}
            </p>
            <p>
              <span>{{ $t('driver_order.client') }}:</span>
              {{ order.customer_name }}
            </p>
          </div>

          <span class="cot-line-separation"></span>

          <div class="order-info__block">
            <div class="order-info__block_title">{{ $t('driver_order.delivery') }}</div>
            <p>
              <span>{{ $t('driver_order.delivery_type') }}:</span>
              {{ order.shipping_name }}
            </p>
            <p v-if="order.due_date">
              <span>{{ $t('driver_order.delivery_type_date') }}:</span>
              {{ order.due_date }}
            </p>
            <p v-if="order.shipping_time">
              <span>{{ $t('driver_order.delivery_type_time') }}:</span>
              {{ order.shipping_time }}
            </p>
          </div>

          <span class="cot-line-separation"></span>

          <div class="order-info__block">
            <div class="order-info__block_title">{{ $t('driver_order.cargo_details') }}</div>

            <p class="info-item">
              <span>{{ $t('driver_order.cargo_details_weight') }}:</span>
              {{ order.weight }} kg
              <v-popper
                v-if="!order.is_full_weight"
                :hover="true"
                placement="top"
                :content="$t('driver_order.not_all_tools_in_order_message')"
              >
                <i class="far fa-exclamation-circle"></i>
              </v-popper>
            </p>

            <p class="info-item">
              <span>{{ $t('driver_order.cargo_details_volume') }}:</span>
              {{ order.volume }} m3
              <v-popper
                v-if="!order.is_full_volume"
                hover="true"
                placement="top"
                :content="$t('driver_order.not_all_tools_in_order_message')"
              >
                <i class="far fa-exclamation-circle"></i>
              </v-popper>
            </p>
          </div>

          <div class="mb-2 not-selected" v-if="order.client_message">
            <messageDropDown
              :title="$t('driver_order.message_from_customer')"
              :message="order.client_message"
              :closeOnBlur="false"
            >
            </messageDropDown>
          </div>

          <div class="mb-4 not-selected" v-if="order.note">
            <messageDropDown
              :title="$t('driver_order.internal_message')"
              :message="order.note"
              :closeOnBlur="false"
            >
            </messageDropDown>
          </div>

          <v-select
            v-if="!isDriverPage"
            class="cot-select not-selected"
            :placeholder="$t('driver_order.card_assign_driver_label')"
            :options="drivers"
            label="name"
            v-model="assignedDriver"
          >
          </v-select>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
import { getOrderBGColorByShippingId, getOrderTextColorByShippingId } from '../../../../common/order-color';
import { useDriverOrderStore } from '../../../store/driver-order-store';
import messageDropDown from "../message-dropdown/messageDropDown";

export default {
  name: 'CommonDriverOrder',

  components: {
    messageDropDown,
  },

  setup() {
    return {
      driverOrderStore: useDriverOrderStore(),
    }
  },

  props: {
    order: {
      type: Object,
      required: true,
    },

    loading: {
      type: Boolean,
      default: false,
    },

    draggable: {
      type: Boolean,
      default: true,
    },

    droppable: {
      type: Boolean,
      default: true,
    },

    drivers: {
      type: Array,
      default: [],
    },

    action: {
      type: Function,
      default: () => {},
    },

    checkCheckedAll: {
      type: Function,
      default: () => {},
    },

    isDriverPage: {
      type: Boolean,
      default: false,
    },
  },

  data() {
    return {
      showMoreInfo: false,
      assignedDriver: null,
    }
  },

  computed: {
    orderAddress() {
      return `${this.order.address}, ${this.order.city}, ${this.order.zip}`;
    },

    orderBGColor() {
      return getOrderBGColorByShippingId(this.order.shipping_id);
    },

    orderTextColor() {
      return getOrderTextColorByShippingId(this.order.shipping_id);
    },
  },

  watch: {
    assignedDriver() {
      if (this.assignedDriver) {
        this.action(this.order, this.assignedDriver);
      }
    },
  },

  methods: {
    onDragStart(e) {
      e.target.classList.add('dragging');
      e.dataTransfer.effectAllowed = 'move';

      const orders = [...this.driverOrderStore.selectedOrders];

      if (!orders.find((o) => (o.id === this.order.id))) {
        orders.push(this.order);
      }

      e.dataTransfer.setData('application/json', JSON.stringify(orders));
    },

    onDragEnd(e) {
      e.target.classList.remove('dragging');
      this.driverOrderStore.flushSelected();
      this.$emit('orderDragend');
    },

    onDragEnter(e) {
      if (!this.droppable) {
        return;
      }

      e.preventDefault();
    },

    onDragLeave(e) {
      if (!this.droppable) {
        return;
      }

      e.target.classList.remove('drag-on-left', 'drag-on-right');
    },

    onDrop(e) {
      if (!this.droppable) {
        return;
      }

      e.stopPropagation();
      e.preventDefault();

      document.querySelectorAll('.driver-order *').forEach((item) => {
        item.style.pointerEvents = '';
      });

      e.target.classList.remove('drag-on-left', 'drag-on-right');

      const droppedOrders = JSON.parse(e.dataTransfer.getData('application/json'));

      this.$emit('dropped', {
        droppedOrders,
        droppedOnOrder: this.order,
        dropPosition: this.isLeftOfElement(e.target, e.x) ? 'left' : 'right',
      });

      return false;
    },

    onDragOver(e) {
      if (!this.droppable) {
        return;
      }

      e.preventDefault();

      if (this.isLeftOfElement(e.target, e.x)) {
        e.target.classList.add('drag-on-left');
        e.target.classList.remove('drag-on-right');
      } else {
        e.target.classList.add('drag-on-right');
        e.target.classList.remove('drag-on-left');
      }
    },

    isLeftOfElement(el, x) {
      const bounding = el.getBoundingClientRect();
      const locPosition = Math.abs(bounding.x - x);

      return locPosition < bounding.width / 2;
    },

    onClick(e) {
      if (!e.target.closest('.not-selected')) {
        this.driverOrderStore.processOrder(this.order);
        this.checkCheckedAll();
      }
    },

    showMoreOnClick() {
      this.showMoreInfo = !this.showMoreInfo;
    },
  }
}
</script>

<style scoped>

</style>
