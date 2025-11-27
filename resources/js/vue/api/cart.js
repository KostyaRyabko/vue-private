import axios, { isLoading } from '@js/common/axios'

export function getCart() {
  return axios.get(`/cart/get-cart`)
}

export function changeAmount(data) {
  return axios.post(`/cart/change-amount-product`, data)
}

export function removeFromCart(rowId = '') {
  return axios.post(`/cart/remove-product`, {rowId})
}

export function removeAllFromCart() {
  return axios.post(`/cart/empty-cart`)
}

export default {
  isLoading,
  getCart,
  changeAmount,
  removeFromCart,
  removeAllFromCart,
}