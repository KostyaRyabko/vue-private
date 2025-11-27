import { ref } from 'vue'
import api from '~/api'

export async function addToCart(product) {
  const formData = new FormData()

  const data = {
    id:                   product.id,
    article_number:       product.article_number,
    primary_id:           product.primary_id,
    price:                product.price,
    cost_price:           product.cost_price,
    name:                 product.name,
    quantity_per_package: product.quantity_per_package,
    sell_as:              product.sell_as,
    unit:                 product.unit,
    discount:             product.discount ?? 0,
    qty:                  product.qty,
  }

  if (product.contact_id && product.contact_name) {
    data.contact_id   = product.contact_id
    data.contact_name = product.contact_name
  }

  for (let key in data) {
    formData.append(key, data[key])
  }

  return await api.postToCartAsFormData(formData)
}

export async function changeAmount(rowId = null, qty = 1) {
  return await api.changeAmount({rowId, qty})
}

export default function useProduct() {
  return {
    addToCart,
    changeAmount,
  }
}