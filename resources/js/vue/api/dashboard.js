import axios, { isLoading } from '@js/common/axios'
import { lang }             from '~/utils'

export function getDashboard() {
  return axios.get(`${lang}/ajax/dashboard`)
}

export default {
  isLoading,
  getDashboard,
}