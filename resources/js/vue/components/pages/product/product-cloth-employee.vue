<template>
  <div class="employee">
    <div class="employee-actions">
      <prime-dropdown
        class="dropdown-employees"
        optionLabel="label"
        :placeholder="$t('product.choose_employee')"
        :filterPlaceholder="$t('product.search')"
        :autoOptionFocus="false"
        :options="employees"
        :emptyMessage="$t('product.no_options')"
        :emptyFilterMessage="$t('product.no_results')"
        v-model="selectedEmployee"
        filter
      >
        <template #filtericon>
          <img src="/assets/images/heroicons/outline/search.svg" width="20" />
        </template>
      </prime-dropdown>
      <prime-button
        class="btn-add-employee secondary-alt"
        icon="far fa-plus"
        :label="$t('product.add')"
        :disabled="!selectedEmployee"
        @click="addEmployeeToGrid"
      />
    </div>

    <div class="employee-grid" v-if="isExtendedGridVisible">
      <div
        class="employee-grid__item"
        v-for="(employee, index) in selectedEmployeeList"
        :key="employee.id"
        :class="{'is-active': employee.id == activeEmployeeVariation?.contact_id}"
        @click="selectEmployeeVariation(employee)"
      >
        <div class="employee-grid__item-header">
          <span class="employee-grid__item-header__name">
            {{ employee.name }}
          </span>
          <span v-if="getEmployeeVariationPrice(employee)" class="employee-grid__item-header__price">
            <span>{{ getEmployeeVariationPrice(employee) }}</span>
            <span>&nbsp; kr/{{ product.priceDisplayTranslated }}</span>
          </span>
        </div>
        
        <div class="employee-grid__item-attributes">
          <prime-dropdown
            class="dropdown-attributes"
            v-for="(item, attrIndex) in attributes" :key="`${employee.id}_${attrIndex}`"
            :autoOptionFocus="false"
            :placeholder="item.label"
            :options="item.values"
            optionLabel="value"
            v-model="employee.attributes[item.label.toLowerCase()]"
            @change="onAttributeChange($event, item, employee)"
          />
          <input
            class="input-quantity form-input"
            type="number"
            min="1"
            v-model.number="employee.quantity"
          >
          <prime-button class="btn-remove-variant secondary" @click.stop="removeEmployeeFromGrid(employee)">
            <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon fa-sm" alt="" />
          </prime-button>
        </div>

        <size-update
          v-if="isSizeUpdateVisible(employee)"
          @cancel="hideSizeUpdate(employee)"
          @confirm="confirmSizeUpdate(employee)"
        >
          {{ $t('product.do_you_want_to_update_size',
            {
              sizeFrom: employee.sizeToUpdate.oldSize.value,
              sizeTo:   employee.sizeToUpdate.newSize.value,
              name:     employee.name
            })
          }}
        </size-update>
      </div>
    </div>

    <data-table
      v-if="isSimpleGridVisible"
      class="employee-grid"
      :items="selectedEmployeeList"
      v-slot="{item: employee, index: employeeIndex}"
    >
      <tr class="employee-grid__item">
        <td class="employee-grid__name">
          {{ employee.name }}
        </td>

        <td class="employee-grid__attributes">
          <quantity-control
            v-model="employee.quantity"
            :step="quantityStep"
            :min-value="quantityStep"
          />
          <button class="btn-remove is-none" @click="removeEmployeeFromGrid(employee)">
            <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon fa-sm" alt="" />
          </button>
        </td>
      </tr>
    </data-table>
  </div>
</template>

<script>
import { mapState }         from 'pinia'
import PrimeDropdown        from 'primevue/dropdown'
import PrimeButton          from 'primevue/button'
import QuantityControl      from '~/components/ui/quantity-control'
import DataTable            from '~/components/ui/data-table'
import SizeUpdate           from '~/components/pages/product/product-cloth-size-update'
import api                  from '~/api'
import useProductSizeUpdate from '~/composable/useProductSizeUpdate'
import useProductStore      from '~/store/product'

export default {
  name: 'ClothEmployee',

  components: {
    PrimeDropdown,
    PrimeButton,
    DataTable,
    SizeUpdate,
    QuantityControl,
  },

  data: () => ({
    employees: [],
    selectedEmployee: null,
  }),

  setup: () => ({
    productStore: useProductStore(),
    ...useProductSizeUpdate()
  }),

  created() {
    this.employees = this.contacts.map(el => {
      const size = this.productStore.sizes.find(size => +size.id === +el.size_id)
      return {
        ...el,
        attributes: { size },
        originalSize: size || {},
        label: size?.value ? `${el.name} (${size?.value})` : `${el.name}`
      }
    })

    // If there is only 1 employee and employee is a buyer
    // then select this employee in dropdown
    if (this.employees.length === 1 && this.product?.current_user_id) {
      this.selectedEmployee = this.employees[0]
    }
  },

  computed: {
    ...mapState(useProductStore, [
      'product',
      'contacts',
      'selectedEmployeeList',
      'attributes',
      'sizes',
      'employeeVariations',
      'activeEmployeeVariation',
      'getEmployeeVariationPrice',
      'isEmployeeValid',
      'quantityStep',
    ]),
    hasAttributes() {
      return this.attributes.length > 0
    },
    isSimpleGridVisible() {
      return !this.hasAttributes && this.selectedEmployeeList.length
    },
    isExtendedGridVisible() {
      return this.selectedEmployeeList.length
    },
  },

  methods: {
    async addEmployeeToGrid() {
      this.selectedEmployee = {...this.selectedEmployee, quantity: this.quantityStep, fullfilled: true}

      this.employees = this.employees.filter(el => el.id !== this.selectedEmployee.id)
      this.productStore.selectedEmployeeList.push(this.selectedEmployee)

      const isValid = this.isEmployeeValid(this.selectedEmployee)

      try {
        isValid && this.attributes.length && await this.getVariation(this.selectedEmployee)
        this.selectedEmployee = null
      }
      catch(err) {
        delete employee.attributes[attribute.label.toLowerCase()]
      }
    },
    
    removeEmployeeFromGrid(employee) {
      employee.attributes.size = employee.originalSize

      //
      // Move employee from employees grid back to employees list to be able to see it in employees dropdown
      //
      for (let index = 0; index < this.selectedEmployeeList.length; index++) {
        if (employee.id === this.selectedEmployeeList[index].id) {
          this.productStore.selectedEmployeeList.splice(index, 1); break;
        }
      }
      
      //
      // If employees list is empty put employee from employees grid to employees list as first item
      //
      if (!this.employees.length) {
        return this.employees.push({...employee})
      }
      
      //
      // Else insert employee from employees grid
      //
      let inserted = false

      for (let i = 0; i < this.employees.length; i++) {
        if (employee.name?.toLowerCase() < this.employees[i].name?.toLowerCase()) {
          this.employees.splice(i, 0, {...employee})
          inserted = true
          break
        }
      }

      //
      // If still not inserted then put employee in employees list as last item
      //
      !inserted && this.employees.push({...employee})

      this.productStore.removeEmployeeVariation(employee.id)
    },

    async onAttributeChange(e, attribute, employee) {
      const isValid = this.isEmployeeValid(employee)

      isValid && await this.getVariation(employee).catch(() => {
        delete employee.attributes[attribute.label.toLowerCase()]
      })

      if (attribute.label.toLowerCase() !== 'size')
        return

      if (employee.originalSize.value === e.value.value)
        return

      employee.sizeToUpdate = {
        newSize: e.value,
        oldSize: employee.originalSize
      }

    },

    async getVariation(employee) {
      try {
        const variation = await this.productStore.fetchVariation(employee.attributes)

        this.productStore.setEmployeeVariations(employee.id, {
          ...variation,
          qty:          employee.quantity,
          contact_id:   employee.id,
          contact_name: employee.name,
        })
        return variation
      }
      catch(err) {
        cot.toastError(err)
        throw err
      }
    },
    selectEmployeeVariation(employee = {}) {
      if (!this.employeeVariations) return

      const variation = Object.values(this.employeeVariations).find(el => +employee.id === +el.contact_id)
      this.productStore.activeEmployeeVariation = variation
    },
  }
}
</script>

<style lang="scss" scoped>
.employee {
  &-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
  }

  &-grid {
    border: none;
    margin-top: 1.5rem;

    &__item, &__item td {
      border: 1px solid transparent;
      padding: 12px 16px 16px;

      &.is-active {
        border: 1px solid #87A0A2;
        border-radius: 8px;
      }

      &-header {
        font-weight: 700;
        display: flex;
        justify-content: space-between;
        cursor: pointer;

        &__price span:first-child {
          color: #649E31;
        }
      }
      
      &-attributes {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        padding-top: 0.75rem;
      }
    }

    &__quantity {
      padding-left: 1.5rem;
    }
    
    .input-quantity {
      text-align: left;
      width: 64px;
    }
  }

  .dropdown {
    &-employees {
      width: 264px;
    }
    
    &-attributes {
      width: 144px;
    }
  }
}
@media (max-width: 480px) {
  .dropdown-employees,
  .btn-add-employee,
  .btn-remove-variant {
    flex: 1 1 144px;
  }
  .input-quantity {
    text-align: left;
  }
  .input-quantity,
  .dropdown-attributes {
    width: 192px;
    flex: 1 1 144px;
  }
}
</style>
