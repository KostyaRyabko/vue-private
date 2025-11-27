import { defineStore } from 'pinia'
import api             from '~/api'
// import productData     from '~/store/mocks/mock-product.js'
// import productData     from '~/store/mocks/mock-product-tshirt.js'
// import productData     from '~/store/mocks/mock-product-no-sizes.js'
// import productData     from '~/store/mocks/mock-product-belt.js'
// import productData     from '~/store/mocks/mock-product-regnbyxor.js'
// import variationData   from '~/store/mocks/mock-variation-1615.js'
// import variationData   from '~/store/mocks/mock-variation-1891.js'
// import productData   from '~/store/mocks/mock-hantverksbyxa.js'

const isMockMode = false
// const isMockMode = true

export const useProductStore = defineStore('product', {
  state: () => ({
    parentProduct: {}, // should be an empty object, but not null to avoid multiple 'product?.' on main product page
    contacts: [],
    attributes: [],
    companyVariation: null,
    employeeVariations: null,
    activeEmployeeVariation: null,
    clothSelector: 'ClothCompany', // ClothCompany // ClothEmployee
    selectedCompanyAttributes: {},
    selectedEmployeeList: [],
    productQuantity: 1,
    flags: {},
    elements: null,
  }),

  getters: {
    product(state) {
      if (this.isCloth && this.isClothCompany) {
        return this.companyVariation || this.parentProduct
      }
      if (this.isCloth && this.isClothEmployee) {
        return this.activeEmployeeVariation || this.parentProduct
      }
      return this.parentProduct
    },
    contacts(state) {
      return state.product?.current_user_id
        ? state.product?.contacts.filter(el => el.id == state.product?.current_user_id)
        : state.product?.contacts || []
    },
    sizes(state) {
      return state.attributes.find(el => el.label.toLowerCase() === 'size')?.values || []
    },
    quantityStep(state) {
      return parseInt(this.product.sell_as) ? 1 : parseInt(this.product.quantity_per_package)
    },
    finalPrice(state) {
      if (this.product.is_package) {
        if (this.product.user_package_price || this.product.package_price) {
          return parseFloat(this.product.user_package_price || this.product.package_price).toFixed(2)
        }
      }
      return this.product.show_only_user_price && this.product.belstroj_price
        ? parseFloat(this.product.belstroj_price).toFixed(2)
        : parseFloat(this.product.userPrice).toFixed(2)
    },
    params(state) {
      //
      // Always show params from parent product, not from product variation
      //
      return state.parentProduct.params
    },
    files(state) {
      //
      // Show files from product variation
      //
      return state.product.files
    },
    withoutClient(state) {
      return state.flags.withoutClient
    },
    isUserAuthorized(state) {
      return state.flags.isUserAuthorized
    },
    isSeller(state) {
      return state.flags.isSeller
    },
    isBuyer(state) {
      return state.parentProduct?.account_type && state.parentProduct?.account_type === 1
    },
    isFavorite(state) {
      return state.flags.isFavorite
    },
    isProductEmpty(state) {
      return !Object.keys(this.product).length
    },
    isTool(state) {
      // use parent product instead of computed product to avoid circular dependencies
      return this.parentProduct?.type === 'tool'
    },
    isPackage(state) {
      return state.flags.isPackage
    },
    isQuantityLocked(state) {
      return !!this.product.sell_as_locked
    },
    isCloth(state) {
      // use parent product instead of computed product to avoid circular dependencies
      return this.parentProduct?.type === 'clothes'
    },
    isClothCompany(state) {
      return state.clothSelector === 'ClothCompany'
    },
    isClothEmployee(state) {
      return state.clothSelector === 'ClothEmployee'
    },
    isClothCompanyValid(state) {
      return state.attributes.every(attr => !!this.selectedCompanyAttributes[attr.label.toLowerCase()])
        && state.productQuantity > 0
    },
    isClothEmployeeValid(state) {
      return state.selectedEmployeeList.length > 0
        && state.selectedEmployeeList.every(employee => this.isEmployeeValid(employee))
    },
    isEmployeeValid(state) {
      return (employee) =>
        state.attributes.length > 0
          ? state.attributes.every(attr => !!employee.attributes[attr.label.toLowerCase()]) && employee.quantity > 0
          : employee.quantity > 0
        /*
        state.attributes.every(attr => !!employee.attributes[attr.label.toLowerCase()])
        && employee.quantity > 0
        && state.attributes.length > 0
        */
    },
    getEmployeeVariationPrice(state) {
      return (employee = {}) => {
        if (!state.employeeVariations) return ''

        const variation = Object.values(state.employeeVariations).find(el => +employee.id === +el.contact_id)
        return variation ? parseFloat(variation.userPrice)?.toFixed(2) : ''
      }
    },
    getPrice(state) {
      return (src = {}) => src.show_only_user_price && src.belstroj_price ? src.belstroj_price : src.price
    },
    getDiscount(state) {
      return (src = {}) => {
        if (src.is_package) {
          if (src.user_package_price || src.package_price) {
            return src.user_package_price || src.package_price
          }
        }
        return src.show_only_user_price && src.belstroj_price ? 0 : src.discount
      }
    },
  },

  actions: {
    setFlags(flags = {}) {
      this.flags = flags
    },

    async fetchProductData(productName = '') {
      try {
        const { data } = await api.getProductData(
          !isMockMode ? productName : 't-shirt'
        )
        this.parentProduct = data
        this.attributes = data.attributes
        this.productQuantity = this.quantityStep
      }
      catch(err) {
        if (isMockMode) {
          this.parentProduct = productData
          this.attributes = productData.attributes
          this.productQuantity = this.quantityStep
        }
        throw err
      }
    },

    async fetchVariation(selectedAttributes) {
      const formData = {
        attributes_list: [],
        id: this.parentProduct.id
      }

      for (const attribute of Object.values(this.attributes)) {
        formData.attributes_list.push(
          selectedAttributes[attribute.label.toLowerCase()].id
        )
      }

      try {
        const { data } = await api.postVariation(formData)
        
        if (data.success) {
          return data.variation
        }
        else {
          if (isMockMode) {
            return variationData.variation
          }
          throw new Error('Vi ber om ursäkt, den valda variationen är för närvarande inte tillgänglig.')
        }
      }
      catch(err) {
        throw err
      }
    },
    
    setCompanyVariation(variation) {
      this.companyVariation = variation
    },
    
    setEmployeeVariations(employeeId, variation) {
      if (!this.employeeVariations) {
        this.employeeVariations = {}
      }
      this.employeeVariations[employeeId] = variation
      this.activeEmployeeVariation = variation
    },
    
    removeEmployeeVariation(employeeId) {
      if (this.employeeVariations) {
        //
        // remove variation from employee variation list
        //
        delete this.employeeVariations[employeeId]

        //
        // if deleted variation and activeEmployeeVariation are the same
        // then remove activeEmployeeVariation as well
        //
        if (this.activeEmployeeVariation?.contact_id === employeeId) {
          delete this.activeEmployeeVariation;
          this.activeEmployeeVariation = null
        }
  
        //
        // if there are no other employeeVariations left
        // then remove employeeVariations object
        //
        if (!Object.keys(this.employeeVariations).length) {
          this.employeeVariations = null
        }
      }
    },

    getEmployeeVariationQuantity(employeeID) {
      return this.selectedEmployeeList.find(el => +el.id === +employeeID)?.quantity || 0
    },
    
    async addToCart() {
      const formData = this.getFormData()
      
      if (this.isPackage) {
        return api.postPackageToCartAsFormData(formData)
      }
      
      return formData.cart && Array.isArray(formData.cart)
        ? api.postToCartAsObject(formData)
        : api.postToCartAsFormData(formData)
    },

    getFormData() {
      //
      // ClothEmployee
      //
      if (this.isClothEmployee) {
        if (this.employeeVariations) {
          const cart = []

          for (let [employeeId, el] of Object.entries(this.employeeVariations)) {
            cart.push({
              id:                   el.id,
              name:                 el.name,
              article_number:       el.article_number,
              primary_id:           el.primary_id,
              quantity_per_package: el.quantity_per_package,
              sell_as:              el.sell_as,
              unit:                 el.unit,
              cost_price:           el.cost_price,
              contact_id:           el.contact_id,
              contact_name:         el.contact_name,
              qty:                  this.getEmployeeVariationQuantity(employeeId),
              price:                this.getPrice(el),
              discount:             this.getDiscount(el),
            })
          }
          return {cart}
        }
        else {
          return {
            cart: this.selectedEmployeeList.map(el => ({
              id:                   this.parentProduct.id,
              name:                 this.parentProduct.name,
              article_number:       this.parentProduct.article_number,
              primary_id:           this.parentProduct.primary_id,
              quantity_per_package: this.parentProduct.quantity_per_package,
              sell_as:              this.parentProduct.sell_as,
              unit:                 this.parentProduct.unit,
              cost_price:           this.parentProduct.cost_price,
              contact_id:           el.id,
              contact_name:         el.name,
              qty:                  el.quantity,
              price:                this.getPrice(this.parentProduct),
              discount:             this.getDiscount(this.parentProduct),
            }))
          }
        }
      }

      //
      // Use FormData for all cases except ClothEmployee
      //
      const formData = new FormData()

      //
      // ClothCompany
      //
      if (this.isClothCompany && this.companyVariation) {
        const cartData = {
          id:                   this.companyVariation.id,
          name:                 this.companyVariation.name,
          article_number:       this.companyVariation.article_number,
          primary_id:           this.companyVariation.primary_id,
          quantity_per_package: this.companyVariation.quantity_per_package,
          sell_as:              this.companyVariation.sell_as,
          unit:                 this.companyVariation.unit,
          cost_price:           this.companyVariation.cost_price,
          qty:                  this.productQuantity,
          price:                this.getPrice(this.companyVariation),
          discount:             this.getDiscount(this.companyVariation) ?? 0,
        }
        for (let key in cartData) {
          formData.append(key, cartData[key])
        }
        return formData
      }

      //
      // Package (Lego product)
      //
      if (this.isPackage) {
        this.parentProduct?.sub_prices?.elements.forEach(el => {
          for (const [key, value] of Object.entries(el)) {
            formData.append(`package[${el.id}][${key}]`, value)
          }
        })
        formData.append('qty', this.productQuantity)

        return formData
      }

      //
      // Simple product (not clothes)
      //
      const cartData = {
        id:                   this.parentProduct.id,
        name:                 this.parentProduct.name,
        article_number:       this.parentProduct.article_number,
        primary_id:           this.parentProduct.primary_id,
        quantity_per_package: this.parentProduct.quantity_per_package,
        sell_as:              this.parentProduct.sell_as,
        unit:                 this.parentProduct.unit,
        cost_price:           this.parentProduct.cost_price,
        qty:                  this.productQuantity,
        price:                this.getPrice(this.parentProduct),
        discount:             this.getDiscount(this.parentProduct) ?? 0,
      }
      for (let key in cartData) {
        formData.append(key, cartData[key])
      }
      return formData
    },
  }
})

export default useProductStore