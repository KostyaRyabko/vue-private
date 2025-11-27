import axios, { isLoading } from '@js/common/axios'

export function getArchives(params = { page: 1, per_page: 10 }) {
  return axios.get(`/ajax/objects/archived`, { params })
}

export function postRestore(id) {
  return axios.post(`/ajax/objects/restore/${id}`)
}

export default {
  isLoading,
  getArchives,
  postRestore,
}