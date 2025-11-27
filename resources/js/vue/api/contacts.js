import axios, { isLoading } from '@js/common/axios'

export function getContacts(params = { page: 1, per_page: 10 }) {
  return axios.get(`/ajax/contacts`, {params})
}

export function getObjectContacts() {
  return axios.get(`/ajax/objects/contacts-data`)
}

export function postContact(data = {}) {
  return axios.post(`/ajax/contacts`, data)
}

export function patchContact(data = {}) {
  return axios.patch(`/ajax/contacts`, data)
}

export function deleteContact(id) {
  return axios.delete(`/ajax/contacts/${id}`)
}

export const getAllContacts = getObjectContacts

export default {
  isLoading,
  getContacts,
  getObjectContacts,
  getAllContacts,
  postContact,
  patchContact,
  deleteContact,
}