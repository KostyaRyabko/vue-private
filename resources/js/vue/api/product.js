import axios, { isLoading } from '@js/common/axios'

export function getProductData(productName = '') {
  return axios.get(`/ajax/productlist/${productName}`)
}

export function postVariation(data = {}) {
  return axios.post(`/ajax/productlist/variation`, data)
}

export function postToCartAsObject(data = {}) {
  return axios.post('/en/cart/add-product', data)
}

export function postToCartAsFormData(data = {}) {
  return axios.post('/en/cart/add-product', data, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export function postPackageToCartAsFormData(data = {}) {
  return axios.post('/en/cart/add-package', data, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export function getResourceProduct(primaryId, orderId, params = {}) {
  return axios.get(`/en/get-resource-product/${primaryId}/${orderId}`, { params })
}

export default {
  isLoading,
  getProductData,
  postVariation,
  postToCartAsObject,
  postToCartAsFormData,
  postPackageToCartAsFormData,
  getResourceProduct,
}