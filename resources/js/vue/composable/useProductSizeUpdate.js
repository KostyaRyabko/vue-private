import api             from '~/api'
import useProductStore from '~/store/product'

export default function useProductSizeUpdate() {
  const store = useProductStore()

  function getSizeUpdateMessage(employee) {
    return `Do you want to update “${ employee?.sizeToUpdate?.oldSize?.value }” size to “${ employee?.sizeToUpdate?.newSize?.value }” for ${ employee.name }?`
  }
  
  function isSizeUpdateVisible(employee) {
    return employee.sizeToUpdate && employee.sizeToUpdate?.oldSize?.value && employee.sizeToUpdate?.newSize?.value
  }
  
  function hideSizeUpdate(employee) {
    delete employee.sizeToUpdate
  }
  
  async function confirmSizeUpdate(employee) {
    const formData = {
      id:        employee.id,
      sizeValue: employee.sizeToUpdate.newSize.id,
      size:      store.product.category,
    }
    try {
      const { data } = await api.updateSize(formData)

      if (data.status) {
        const size = employee.sizeToUpdate.newSize
        
        employee.originalSize = {...size}
        employee.label = size?.value ? `${employee.name} (${size?.value})` : `${employee.name}`

        hideSizeUpdate(employee)
      }

      cot.toastSuccess(
        this.$t('product.size_updated_successfully')
      )
    }
    catch(err) {
      console.log(err)
      cot.toastError(
        this.$t('product.something_went_wrong')
      )
    }
  }

  return {
    getSizeUpdateMessage,
    isSizeUpdateVisible,
    hideSizeUpdate,
    confirmSizeUpdate
  }
}