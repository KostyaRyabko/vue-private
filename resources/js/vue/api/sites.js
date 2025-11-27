import axios, { isLoading } from '@js/common/axios'

export function getSites(params = { page: 1, per_page: 10 }) {
  return axios.get(`/ajax/objects`, { params })
}

export function postSite(data = {}) {
  return axios.post(`/ajax/objects`, data)
}

export function patchSite(data = {}) {
  return axios.patch(`/ajax/objects`, data)
}

export function postCloseSite(id) {
  return axios.post(`/ajax/objects/close/${id}`)
}

export default {
  isLoading,
  getSites,
  postSite,
  patchSite,
  postCloseSite,
}
