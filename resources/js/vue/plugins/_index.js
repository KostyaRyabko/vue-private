import { isLoading } from '@js/common/axios'
import i18n          from '@js/lang/i18n-vue'
import api           from '~/api'
import utils         from '~/utils'
import { sanitize }  from 'dompurify'

const $t = i18n.global.t

import {
  toastSuccess,
  toastCritic,
  toastError,
  toastInfo,
  toastWarning,
} from '@js/components/toast'

export const toast = {
  success: toastSuccess,
  critic:  toastCritic,
  error:   toastError,
  info:    toastInfo,
  warning: toastWarning,
}

export const plugins = {
  install: (app, options) => {
    app.config.globalProperties.$isLoading = isLoading
    app.config.globalProperties.$utils = utils
    app.config.globalProperties.$lang = utils.lang
    app.config.globalProperties.$breakpoint = utils.breakpoint // function
    app.config.globalProperties.$api = api
    app.config.globalProperties.$toast = toast
    app.config.globalProperties.$ts = (text, params) => sanitize($t(text, params))
  }
}

export default plugins