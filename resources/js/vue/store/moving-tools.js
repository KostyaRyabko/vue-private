import { defineStore } from 'pinia'
import api             from '~/api'

const today = () => new Date().toISOString().split('T')[0]

export const useMovingToolsStore = defineStore('movingTools', {
  state: () => ({
    siteId: null,
    currentSite: null,
    targetSite: null,
    sites: [],
    tools: [],
    selectedDate: '',
    maxDate: today(),
    minDate: '',
  }),

  // @@@ @getters@
  getters: {
    invoiceDate(state) {
      return state.currentSite
        ? state.currentSite?.last_invoice_date || state.currentSite?.created_date
        : today()
    },
    nextInvoiceDate(state) {
      if (!state.currentSite?.last_invoice_date) {
        const d = new Date(state.currentSite?.created_date || today())
        return new Date(d?.setDate(d?.getDate() - 15))?.toISOString()?.split('T')[0]
      }
      const d = new Date(state.invoiceDate)
      return new Date(d?.setDate(d?.getDate() + 1))?.toISOString()?.split('T')[0]
    },
    isAllToolsSelected(state) {
      return state.tools.every(el => el.isSelected) || false
    },
    selectedTools(state) {
      return state.tools.filter(el => el.isSelected) || []
    },
    selectedToolsCount(state) {
      return state.tools.reduce((count, el) => count + el.isSelected + 0, 0) || 0
    },
    isSelectedDateValid(state) {
      if (this.selectedDate) {
        /*
        return !this.invoiceDate
          ? true
          : this.selectedDate > this.invoiceDate && this.selectedDate <= this.maxDate
        */
        return this.selectedDate >= this.nextInvoiceDate && this.selectedDate <= this.maxDate
      }
      return true
    },
    hasErrors(state) {
      return state.tools.some(el => el.error) || false
    },
    errors(state) {
      return state.tools.filter(el => el.error) || []
    },
  },

  // @@@ @actions@
  actions: {
    // ---------------------------------------------------------------------------------------------
    // [ Fetch tools ] @@@ loadData
    // ---------------------------------------------------------------------------------------------
    async loadData(params = {page: 1, per_page: 1000}) {
      try {
        const { data } = await api.getMovingTools(this.siteId, {...params, ...this.filter})

        this.currentSite = data.object
        
        this.sites = data.objects
          .filter(el => el.id !== data.object.id)
          .map(el => ({...el, full_name: `${el.name} (${el.address})`}))

        this.tools = data?.rentedTools?.data
          // .reduce((acc, el) => acc = [...acc, ...el], []) // Let's keep this commented line here
          .map(el => ({ ...el,
             max: el.amount,
             isSelected: false,
          })
        )
      }
      catch(err) {
        throw err
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Sumbit changes ] @@@ submit
    // ---------------------------------------------------------------------------------------------
    async submit() {
      const formData = new FormData()

      formData.append('object_id', this.currentSite?.id)
      formData.append('next_object_id', this.targetSite?.id)
      formData.append('date', this.selectedDate)

      this.selectedTools.forEach(el => {
        formData.append(`products[${el.type}][${el.id}][id]`, el.id)
        formData.append(`products[${el.type}][${el.id}][code]`, el.code)
        formData.append(`products[${el.type}][${el.id}][name]`, el.name)

        el.tool_type_id && formData.append(`products[${el.type}][${el.id}][tool_type_id]`, el.tool_type_id)
        el.amount       && formData.append(`products[${el.type}][${el.id}][amount]`,       el.amount)
      })

      try {
        await api.postMovingTools(formData)
        return this.loadData()
      }
      catch(err) {
        console.log(err)
        throw err
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Select all rows in table ] @@@ selectAll
    // ---------------------------------------------------------------------------------------------
    selectAll(val = false) {
      this.tools.forEach(el => el.isSelected = val)
      this.selectedDate && this.validateAll(this.selectedDate)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Validate all rows in table ] @@@ validateAll
    // ---------------------------------------------------------------------------------------------
    validateAll(date) {
      this.tools.forEach(el => el.error = (date <= el.start || date > today()) && el.isSelected)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Validate single tool in table ] @@@ validateTool
    // ---------------------------------------------------------------------------------------------
    validateTool(tool = {}) {
      if (this.selectedDate) {
        tool.error = (this.selectedDate <= tool.start || this.selectedDate > today()) && tool.isSelected
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Reset selected date ] @@@ resetSelectedDate
    // ---------------------------------------------------------------------------------------------
    resetSelectedDate() {
      this.selectedDate = today()
    }
  },
})

export default useMovingToolsStore