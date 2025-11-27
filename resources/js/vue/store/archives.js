import { defineStore } from 'pinia'
import mixinPaging     from '~/store/mixin-paging'
import api             from '~/api'

export const useArchivesStore = defineStore('archives', {
  state: () => ({
    dataset: {},
    archiveList: [],
    filter: {
      search: ''
    }
  }),

  getters: {
    ...mixinPaging.getters,

    isFilterEmpty(state) {
      return !state.filter.search
    },
  },

  actions: {
    ...mixinPaging.actions,

    async loadData(params, append = false) {
      try {
        const { data } = await api.getArchives({...params, ...this.filter})

        this.dataset = data
        this.archiveList = !append
          ? Object.values(data?.data)
          : [...this.archiveList, ...Object.values(data?.data)]
        
        return this.paging
      }
      catch(err) {
        throw err
      }
    },

    async restoreArchive(id, preventReload = false) {
      try {
        const { data } = await api.postRestore(id)
        await this.updatePaging(-1)
      }
      catch(err) {
        throw err
      }
    }
  }
})

export default useArchivesStore