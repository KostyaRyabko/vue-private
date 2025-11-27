import axios, { isLoading } from '@js/common/axios'

export function getUserInfo() {
  return axios.get(`/ajax/user/info/`)
}

export function getContactById(id = 1) {
  return axios.get(`/ajax/user/contact/${id}`)
}

export function getCompanyInfo() {
  return axios.get(`/ajax/user/company`)
}

export function updateCompanyInfo(data = {}) {
  return axios.patch(`/ajax/user/company`, data)
}

export function updatePassword(data = {}) {
  return axios.post(`/ajax/user/change-password`, data)
}

export default {
  isLoading,
  getUserInfo,
  getContactById,
  getCompanyInfo,
  updateCompanyInfo,
  updatePassword,
}