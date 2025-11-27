import { defineStore } from 'pinia';

export const useDriverOrderStore = defineStore({
  id: 'driverOrder',

  state: () => ({
    selectedOrders: [],
  }),

  getters: {
    isOrderSelected: (state) => {
      return (order) => (state.selectedOrders.findIndex((sOrder) => sOrder.id === order.id) !== -1);
    },
  },

  actions: {
    /**
     * @param {{ id: number }} order
     */
    processOrder(order) {
      const orderIndex = this.selectedOrders.findIndex((sOrder) => (sOrder.id === order.id));

      if (orderIndex !== -1) {
        this.selectedOrders.splice(orderIndex, 1);
      } else {
        this.selectedOrders.push(order);
      }
    },

    flushSelected() {
      this.selectedOrders = [];
    }
  }
});