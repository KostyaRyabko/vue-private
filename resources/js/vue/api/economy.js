import axios, { isLoading } from '@js/common/axios'

export function getEconomy(params = { page: 1, per_page: 10 }) {
  return axios.get(`/ajax/economy`, {params})
}

export default {
  isLoading,
  getEconomy,
}
