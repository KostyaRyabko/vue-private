import { defineStore } from 'pinia'
import api             from '~/api'

export const useSizesStore = defineStore('store-sizes', {
  state: () => ({
    contact: {},
    sizes: [],
    selectedSizes: {},
  }),

  // @@@ @getters@
  getters: {
    getSize(state) {
      return (category = {}) => category?.values_list?.find(el => el.id === category.user_choice)
    },
    getSizeValue(state) {
      return (group = {}) => this.getSize(group)?.name || '-'
    },
    lbGroup(state) {
      return state.sizes?.lbGroup || {}
    },
    ubGroup(state) {
      return state.sizes?.ubGroup || {}
    },
    otGroup(state) {
      return state.sizes?.otGroup || {}
    },
    hasEmptySizes(state) {
      for (const group of Object.values(this.sizes)) {
        for (const [categoryName, category] of Object.entries(group?.attributes)) {
          if (!category.user_choice) {
            return true
          }
        }
      }
      return false
    },
  },

  // @@@ @actions@
  actions: {
    
    // ---------------------------------------------------------------------------------------------
    // @@@ setInitialSizes
    // ---------------------------------------------------------------------------------------------
    setInitialSizes() {
      for (const group of Object.values(this.sizes)) {
        for (const [categoryName, category] of Object.entries(group?.attributes)) {
          const selectedSize = this.getSize(category)

          if (selectedSize) {
            this.selectedSizes[categoryName] = selectedSize
          }
        }
      }
    },

    // ---------------------------------------------------------------------------------------------
    // @@@ resetSelectedSizes
    // ---------------------------------------------------------------------------------------------
    resetSelectedSizes() {
      for (const key in this.selectedSizes) {
        delete this.selectedSizes[key]
      }
    },

    // ---------------------------------------------------------------------------------------------
    // @@@ checkSizes
    // ---------------------------------------------------------------------------------------------
    checkSizes(sizes = {}) {
      for (const group of Object.values(sizes)) {
        for (const [categoryName, category] of Object.entries(group?.attributes)) {
          if (!category.user_choice) {
            return true
          }
        }
      }
      return false
    },

    // ---------------------------------------------------------------------------------------------
    // @@@ getSizes
    // ---------------------------------------------------------------------------------------------
    async getSizes(id = 0) {
      try {
        const { data } = await api.getContactSizes(id)
        this.sizes = data?.list
        this.profile = data?.contact

        return data
      }
      catch(err) {
        throw err
      }
    },

    // ---------------------------------------------------------------------------------------------
    // @@@ saveSizes
    // ---------------------------------------------------------------------------------------------
    async saveSizes(id) {
      const formData = {id, category: {}}

      for (const [key, category] of Object.entries(this.selectedSizes)) {
        formData.category[key] = category?.id
      }
      return await api.postContactSizes(formData)
    },
  },
})

export default useSizesStore