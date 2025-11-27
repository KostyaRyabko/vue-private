import { ctxmenu } from 'ctxmenu';
import axios from '../../common/axios';
import toast from '../../components/toast';

export const assignOrderMixin = {
  methods: {
    /**
     * @param {{
     *   order: { id: number },
     *   [driver]: { id:number },
     *   [onAssigned]: function,
     *   [beforeAssign]: function,
     * }} params
     */
    assignOrder(params) {
      const options = {
        onAssigned: () => {},
        beforeAssign: () => {},
        ...params,
      };

      options.beforeAssign();

      axios.post('/driver-order/assign', {
        driver_id: options.driver?.id ?? null,
        order_id: options.order.id,
      }).then(() => {
        options.onAssigned();
      }).catch((err) => {
        toast(err.response?.data?.message ?? 'Error', 'critic', {duration: 2000});
        this.ordersLoading = false;
      });
    },

    /**
     * @param {{ id: number, shipping_order: number }[]} orders
     * @param {{ id: number }} [driver]
     * @return {Promise<any>}
     */
    async assignBulk(orders, driver) {
      return axios.post(
        '/ajax/driver-order/assign-orders-bulk',
        {
          orders: orders.map((order) => ({
            order_id: order.id,
            driver_id: driver?.id ?? null,
            shipping_order: order.shipping_order ?? 0,
          }))
        });
    }
  }
};

export const withDriversMixin = {
  data() {
    return {
      drivers: [],
    };
  }
};

export const orderContextMixin = {
  mixins: [assignOrderMixin, withDriversMixin],

  methods: {
    /**
     * @param event
     * @param {{
     *   id: number,
     *   [driver_assign_id]: number|null
     * }} order
     * @param {function} action
     *
     */
    showOrderContext(event, order, action) {
      const driverItems = [];

      this.drivers.forEach((driver) => {
        if (!order.driver_assign_id || order.driver_assign_id !== driver.id) {
          driverItems.push({
            text: driver.name,
            action: () => {
              action(driver);
            }
          });
        }
      });

      ctxmenu.show([
        { text: this.$t('driver_order.assign_to_driver') },
        ...driverItems,
      ], event);
    }
  }
};

/**
 * @param {{name: string}[]} list
 */
export const sortDrivers = (list) => {
  return list.sort((a, b) => {
    const aVal = String(a.name).toLocaleLowerCase();
    const bVal = String(b.name).toLocaleLowerCase();

    if (aVal > bVal) {
      return 1;
    } else if (aVal < bVal) {
      return -1;
    }
    return 0;
  });
}
