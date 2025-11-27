import axios, { isLoading } from '@js/common/axios'

export function getContactSizes(contactId = 0) {
  return axios.get(`/ajax/contacts/${contactId}`)
}

export function postContactSizes(data = {}) {
  return axios.post(`/ajax/contacts/update`, data)
}

export function updateSize(data = {}) {
  return axios.post(`/ajax/contacts/storeSize`, data)
}

export default {
  isLoading,
  getContactSizes,
  postContactSizes,
  updateSize,
}