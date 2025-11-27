import axios, { isLoading } from '@js/common/axios'

export function getMovingTools(id = 0, params = {page: 1, per_page: 1000}) {
  console.log('getMovingTools', params)
  return axios.get(`/ajax/moving-tools/${id}`, { params })
}

export function postMovingTools(data = {}) {
  return axios.post(`/ajax/moving-tools/${data.get('object_id')}`, data, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export function postObjectMoveTools(data = {}) {
  console.log('id', data.get('object_id'))

  return axios.post(`/object-move-tools/${data.get('object_id')}`, data, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export default {
  isLoading,
  getMovingTools,
  postMovingTools,
  postObjectMoveTools,
}