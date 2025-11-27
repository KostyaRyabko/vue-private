import { breakpoint } from '~/utils'

export default {
  getters: {
    paging(state) {
      return {
        current:  +this.dataset?.current_page || 1,
        last:     +this.dataset?.last_page || 0,
        total:    +this.dataset?.total || 0,
        per_page: +this.dataset?.per_page || 10,
      }
    }
  },

  actions: {
    async updatePaging(shift = 0) {
      if (shift === -1 && this.dataset.total % this.dataset.per_page === 1) {
        this.dataset.current_page--
      }

      if (breakpoint().sm) {
        await this.loadData({
          page:     this.paging.current,
          per_page: this.paging.per_page
        })
      }
      else {
        const current = this.paging.current
        const last = this.paging.last
        const per_page = this.paging.per_page
        const total = this.paging.total
        
        await this.loadData({
          page:     1,
          per_page: this.paging.current * this.paging.per_page
        })
        
        this.dataset.current_page = current
        this.dataset.last_page = last
        this.dataset.per_page = per_page
      }

      return this.paging
    }
  }
}
