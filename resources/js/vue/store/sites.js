import { defineStore }     from 'pinia'
import useContactListStore from '~/store/contacts'
import mixinPaging         from '~/store/mixin-paging'
import api                 from '~/api'
import i18n                from "@js/lang/i18n-vue"

const $t = i18n.global.t
const contactListStore = useContactListStore()

function difference(arr1, arr2) {
  const map = new Map(arr2.map(el => [el.id, el]))
  return arr1.filter(el => !map.has(el.id))
}

function resetSiteForm() {
  return {
    name: '',
    address: '',
    postnummer: '',
    ort: '',
    selectedPrimaryContact: null,
    selectedSecondaryInitContacts: [],
    selectedSecondaryContacts: [],
  }
}

export const useSitesStore = defineStore('sites', {
  state: () => ({
    dataset: {},
    siteList: [],
    primaryContactList: [],
    secondaryContactList: [],
    siteFormData: resetSiteForm(),
    filter: {
      search: ''
    }
  }),

  // @@@ @getters@
  getters: {
    ...mixinPaging.getters,

    isSiteFormReady(state) {
      return Object.values(state.siteFormData).every(el => !!el)
      // return state.siteFormData.name && state.siteFormData.selectedPrimaryContact
    },
    isFilterEmpty(state) {
      return !state.filter.search
    },
  },

  // @@@ @actions@
  actions: {
    ...mixinPaging.actions,

    resetSiteForm() {
      this.siteFormData = resetSiteForm()	
    },

    // ---------------------------------------------------------------------------------------------
    // [ Fetch sites with paging ] @@@ loadData
    // ---------------------------------------------------------------------------------------------
    async loadData(params, append = false) {
      try {
        const { data } = await api.getSites({...params, ...this.filter})

        this.dataset = data
        this.siteList = !append
          ? Object.values(data?.data)
          : [...this.siteList, ...Object.values(data?.data)]

        return this.paging
      }
      catch(err) {
        throw err
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Save site ] @@@ saveSite
    // ---------------------------------------------------------------------------------------------
    async saveSite(action = 'postSite') {
      const formData = {
        ...this.siteFormData,

        customer_contact_id: this.siteFormData.selectedPrimaryContact.primary_id,
        second_contacts_id:  this.siteFormData.selectedSecondaryContacts.map(el => el.primary_id),

        // fields for secondary contacts update
        secondary_contact_add: difference(
          this.siteFormData.selectedSecondaryContacts,
          this.siteFormData.selectedSecondaryInitContacts,
        )?.map(el => el.primary_id),
        
        secondary_contact_remove: difference(
          this.siteFormData.selectedSecondaryInitContacts,
          this.siteFormData.selectedSecondaryContacts,
        )?.map(el => el.primary_id),
      }

      // no need to send these fields
      delete formData.selectedPrimaryContact
      delete formData.selectedSecondaryInitContacts
      delete formData.selectedSecondaryContacts

      try {
        const { data } = await api[action](formData)
        await this.updatePaging()
        return data
      }
      catch(err) {
        throw err
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Create site ] @@@ createSite
    // ---------------------------------------------------------------------------------------------
    async createSite() {
      return this.saveSite('postSite')
    },

    // ---------------------------------------------------------------------------------------------
    // [ Update site ] @@@ updateSite
    // ---------------------------------------------------------------------------------------------
    async updateSite() {
      return this.saveSite('patchSite')
    },

    // ---------------------------------------------------------------------------------------------
    // [ Duplicate site ] @@@ duplicateSite
    // ---------------------------------------------------------------------------------------------
    async duplicateSite() {
      return this.saveSite('postSite')
    },

    // ---------------------------------------------------------------------------------------------
    // [ Archive site ] @@@ archiveSite
    // ---------------------------------------------------------------------------------------------
    async archiveSite(id, preventReload = false) {
      try {
        const { data } = await api.postCloseSite(id)
        await this.updatePaging(-1)
      }
      catch(err) {
        throw err
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Remove secondary contact ] @@@ removeSecondaryContact
    // ---------------------------------------------------------------------------------------------
    removeSecondaryContact(contactItem = {}) {
      this.siteFormData.selectedSecondaryContacts = this.siteFormData.selectedSecondaryContacts?.filter(
        el => el.id !== contactItem.id
      )
    }
  }
})

export default useSitesStore