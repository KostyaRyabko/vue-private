import { defineStore } from 'pinia'
import api             from '~/api'
import mixinPaging     from '~/store/mixin-paging'
import i18n            from '@js/lang/i18n-vue'
import useContact      from '~/composable/useContact'

const $t = i18n.global.t
const contact = useContact()

export const useContactListStore = defineStore('contacts', {
  state: () => ({
    dataset: {},
    contactList: [],

    filter: {
      id: '',
      name: '',
      email: '',
      phone: '',
      titles: [],
      userRights: [],
    }
  }),

  // @@@ @getters@
  getters: {
    ...mixinPaging.getters,

    isFilterActive(state) {
      return Object.values(this.filter).some(el => {
        if (Array.isArray(el)) {
          return el.length > 0
        }
        return !!el
      })
    },
  },

  // @@@ @actions@
  actions: {
    ...mixinPaging.actions,

    // ---------------------------------------------------------------------------------------------
    // [ Fetch contacts with paging ] @@@ loadData
    // ---------------------------------------------------------------------------------------------
    async loadData(params = {}, append = false) {
      const filter = this.getSelectedFilters()

      try {
        const { data } = await api.getContacts({...params, ...filter})
        this.dataset = data?.contacts
        this.contactList = !append
          ? Object.values(data?.contacts?.data)
          : [...this.contactList, ...Object.values(data?.contacts?.data)]
        
        !contact.titles.length && contact.setTitles(data?.titles)

        return this.paging
      }
      catch(err) {
        throw err
      }
    },
    
    // ---------------------------------------------------------------------------------------------
    // [ Reset filter ] @@@ resetFilter
    // ---------------------------------------------------------------------------------------------
    resetFilter() {
      for (let key in this.filter) {
        const el = this.filter[key]
        this.filter[key] = typeof(el) === 'string' ? '' : []
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Get selected filter ] @@@ getSelectedFilters
    // ---------------------------------------------------------------------------------------------
    getSelectedFilters() {
      const filter = {}

      for (const [key, value] of Object.entries(this.filter)) {
        if (typeof(value) === 'string' && value) {
          filter[key] = value
        }
        if (key === 'titles' && value.length) {
          filter.type = value.map(el => el.type)
        }
        if (key === 'userRights' && value.length) {
          filter.role = value.map(el => el.role)
        }
      }
      return filter
    }
  }
})

export default useContactListStore