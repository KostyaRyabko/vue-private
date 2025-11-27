import { defineStore } from 'pinia';
import mixinPaging from '~/store/mixin-paging';
import api from '~/api';
import i18n            from '@js/lang/i18n-vue'

export const useEconomyStore = defineStore('economy', {
  state: () => ({
    dataset: {},
    dataEconomy: {},
    invoices: {},
    statuses: [],
    statusesOptions: [],
    types: [],
    typesOptions: [],

    filter: {
      search: '',
      statusesData: [],
      typesData: [],
      dateFrom: null,
      dateTo: null
    }
  }),

  getters: {
    ...mixinPaging.getters,

    isFilterActive(state) {
      return Object.values(state.filter).some(el => {
        if (Array.isArray(el)) {
          return el.length > 0;
        }
        return !!el;
      });
    },

    customerMailContact() {
      return this.dataEconomy?.userData?.customer?.customer_mail_contact ?? '';
    },

    limitsUnpaid() {
      return this.dataEconomy?.limits?.unpaid ?? 0;
    },

    limitsOverdue() {
      return this.dataEconomy?.limits?.overdue ?? 0;
    },

    limitsLimit() {
      return this.dataEconomy?.limits?.limit ?? 0;
    },

    customer() {
      return this.dataEconomy?.userData?.customer ?? null;
    },

    invoiceEmail() {
      return this.dataEconomy.userData?.customer?.invoice_email ?? '';
    },

    address() {
      return this.dataEconomy.userData?.customer?.address ?? '';
    },

    zip() {
      return this.dataEconomy.userData?.customer?.zip ?? '';
    },

    city() {
      return this.dataEconomy.userData?.customer?.city ?? '';
    },
  },

  actions: {
    ...mixinPaging.actions,

    async loadData(params = {}, append = false) {
      try {
        const filter = this.getSelectedFilters()
        const { data } = await api.getEconomy({ ...params, ...filter });

        this.dataset = data?.invoices;
        this.dataEconomy = data;
        this.statuses = data.statuses;
        this.setStatuses(data.statuses);
        this.setTypes(data.types);
        this.types = data.types;
        this.invoices = !append
          ? data?.invoices : {
            ...data.invoices,
            data: [...this.invoices.data, ...data.invoices.data]
          };

        return this.paging;
      } catch (err) {
        throw err;
      }
    },
    setStatuses(statuses = {}) {
      const arr = []
      for (let type in statuses) {
        if(statuses[type].name !== 'overdue') {
          arr.push({
            value: type,
            key: statuses[type].name,
            label: i18n.global.t(`economy.filters.${statuses[type].name}`),
          });
        }
      }
      this.statusesOptions = arr
    },
    setTypes(types = {}) {
      const arr = []
      for (let type in types) {
        if(types[type] !== 'bonus') {
          arr.push({
            value: type,
            key: types[type],
            label: i18n.global.t(`economy.filters.${types[type]}`),
          });
        }
      }
      this.typesOptions = arr
    },
    getSelectedFilters() {
      const filter = {}

      for (const [key, value] of Object.entries(this.filter)) {
        if (typeof(value) === 'string' && value) {
          filter[key] = value
        }
        if (key === 'typesData' && value.length) {
          filter.typesData = value.map(type => type.value).join(',');
        }
        if (key === 'statusesData' && value.length) {
          filter.statusesData = value.map(type => type.value).join(',');
        }
      }
      return filter
    },
    async resetFilter() {
      this.filter.search = '';
      this.filter.statusesData = [];
      this.filter.typesData = [];
      this.filter.dateFrom = null;
      this.filter.dateTo = null;
      await this.loadData();
    }
  }
});

export default useEconomyStore;
