import { defineStore } from 'pinia';
import mixinPaging     from '~/store/mixin-paging'
import api             from '~/api';

const today = () => new Date().toISOString().split('T')[0]
const monthAgo = () => {
  const d = new Date()
  return new Date(d.setMonth(d.getMonth() - 1)).toISOString().split('T')[0]
}

export const useStatisticStore = defineStore('statistic', {
  state: () => ({
    dataset: {},
    totalSum: '',
    statisticsList: [],

    filter: {
      date_from: monthAgo(),
      date_to: today(),
    }
  }),

  getters: {
    ...mixinPaging.getters,

    isFilterActive(state) {
      return Object.values(this.filter).some(el => !!el);
    },
  },

  actions: {
    ...mixinPaging.actions,

    async loadData(params = {}, append = false) {
      try {
        const { data } = await api.getStatistic({ ...params, ...this.filter });

        this.dataset = data?.statistics;
        this.totalSum = data?.sum;
        this.statisticsList = !append
          ? Object.values(data?.statistics?.data)
          : [...this.statisticsList, ...Object.values(data?.statistics?.data)];

        return this.paging;
      } catch (err) {
        throw err;
      }
    },
    resetFilter() {
      this.filter.date_from = monthAgo();
      this.filter.date_to = today();
    },
  }
});

export default useStatisticStore;
