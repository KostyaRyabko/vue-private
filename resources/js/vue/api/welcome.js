import axios, { isLoading } from '@js/common/axios'

export function getWelcomeUser(token = '') {
  return axios.post(`/ajax/auth/welcome/${token}`)
}

export function postSavePassword(token = '', data = {}) {
  return axios.post(`/ajax/auth/login-token/${token.token}`, token.data, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export function forgotPassword(data = {}) {
  return axios.post(`ajax/auth/forgot-password-ajax`, data)
}

export function login(data = {}) {
  return axios.post(`ajax/auth/login-ajax/`, data)
}

export default {
  isLoading,
  getWelcomeUser,
  postSavePassword,
  forgotPassword,
  login,
}
