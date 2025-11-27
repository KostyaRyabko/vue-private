import axios, { isLoading } from '@js/common/axios'

export function getStatistic(params = { page: 1, per_page: 10 }) {
  return axios.get(`/ajax/statistic`, {params})
}

export default {
  isLoading,
  getStatistic,
}
